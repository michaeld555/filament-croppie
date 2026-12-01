import Croppie from 'croppie'
import EXIF from 'exif-js'
import '../css/index.css'

// Croppie reads its optional orientation decoder from the browser global.
window.EXIF ??= EXIF

class CroppieField extends HTMLElement {
    connectedCallback() {
        this.listeners = new AbortController()
        const options = { signal: this.listeners.signal }
        this.addEventListener('FilePond:init', ({ detail }) => {
            this.pond = detail.pond
            this.pasteable = this.pond.allowPaste
            this.pond.allowPaste = false
            this.pond.allowDrop = false
        }, options)

        this.addEventListener('change', event => {
            if (!event.target.matches('input[type=file]')) return
            const file = event.target.files[0]
            event.stopPropagation()
            event.target.value = ''
            this.edit(file)
        }, { ...options, capture: true })

        this.addEventListener('dragover', event => event.preventDefault(), options)
        this.addEventListener('drop', event => {
            event.preventDefault()
            this.edit(event.dataTransfer.files[0])
        }, options)
        this.addEventListener('paste', event => {
            const file = event.clipboardData.files[0]
            if (file && this.pasteable) {
                event.preventDefault()
                this.edit(file)
            }
        }, options)
        this.addEventListener('click', event => {
            if (event.target.closest('[data-save]')) this.save()
            if (event.target.closest('[data-cancel]')) this.dialog.close()
        }, options)
        this.addEventListener('close', event => {
            if (event.target === this.dialog && !this.dialog.open) this.reset()
        }, { ...options, capture: true })
    }

    get dialog() {
        return this.querySelector('dialog')
    }

    async edit(file) {
        if (!file || !this.pond || this.hasAttribute('data-disabled') || this.dialog.open) return
        const feedback = this.querySelector('[data-feedback]')
        feedback.textContent = ''
        const heicExtension = file.name.match(/\.(heic|heif)$/i)?.[1].toLowerCase()
        const type = (!file.type || file.type === 'application/octet-stream') && heicExtension
            ? 'image/' + heicExtension : file.type
        const isHeic = /^image\/hei[cf](-sequence)?$/.test(type)
        const accepted = this.pond.acceptedFileTypes
        if (accepted?.length && !accepted.some(mime => mime === type || (mime.endsWith('/*') && type.startsWith(mime.slice(0, -1))))) {
            feedback.textContent = this.dataset.error
            return
        }

        this.reset()
        const editor = document.createElement('div')
        this.querySelector('[data-editor]').replaceChildren(editor)
        this.dialog.querySelector('[data-save]').disabled = true
        this.dialog.showModal()
        // Filament 3 listens for Escape on window even when a child dialog has focus.
        this.dialogListeners = new AbortController()
        window.addEventListener('keydown', event => {
            if (event.key !== 'Escape' || !this.dialog.open) return
            event.preventDefault()
            event.stopImmediatePropagation()
            this.dialog.close()
        }, { capture: true, signal: this.dialogListeners.signal })
        this.url = URL.createObjectURL(file)
        this.filename = this.dataset.name || file.name.replace(/\.[^.]+$/, '')
        const session = this.url
        try {
            if (isHeic) {
                const { heicTo } = await import(this.dataset.heicDecoder)
                if (this.url !== session) return
                const decoded = await heicTo({ blob: file, type: 'image/png' })
                if (this.url !== session) return
                this.decodedUrl = URL.createObjectURL(decoded)
            }
            this.crop = new Croppie(editor, JSON.parse(this.dataset.options))
            await this.crop.bind({ url: this.decodedUrl || session })
            if (this.url === session) this.dialog.querySelector('[data-save]').disabled = false
        } catch {
            if (this.url !== session) return
            this.dialog.close()
            feedback.textContent = this.dataset.error
        }
    }

    async save() {
        const button = this.dialog.querySelector('[data-save]')
        if (button.disabled || !this.crop) return
        button.disabled = true
        const url = this.url
        try {
            const blob = await this.crop.result(JSON.parse(this.dataset.result))
            if (this.url !== url || !this.dialog.open || this.hasAttribute('data-disabled')) return
            const file = new File([blob], this.filename + '.' + blob.type.split('/')[1], { type: blob.type })
            this.dialog.close()
            await this.pond.addFile(file)
        } catch {
            this.querySelector('[data-feedback]').textContent = this.dataset.error
            if (this.url === url && this.dialog.open) this.dialog.close()
        }
    }

    reset() {
        this.dialogListeners?.abort()
        this.crop?.destroy()
        this.crop = null
        if (this.url) URL.revokeObjectURL(this.url)
        if (this.decodedUrl) URL.revokeObjectURL(this.decodedUrl)
        this.decodedUrl = null
        this.url = null
    }

    disconnectedCallback() {
        this.listeners.abort()
        this.reset()
    }
}

if (!customElements.get('filament-croppie')) customElements.define('filament-croppie', CroppieField)
