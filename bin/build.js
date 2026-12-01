import { copyFile, mkdir } from 'node:fs/promises'
import { build, context } from 'esbuild'

const watch = process.argv.includes('--dev')
const options = {
    entryPoints: {
        'filament-croppie': 'resources/js/index.js',
    },
    bundle: true,
    outdir: 'resources/dist',
    minify: !watch,
    sourcemap: watch ? 'inline' : false,
    target: 'es2020',
}

await mkdir(options.outdir, { recursive: true })
await copyFile('node_modules/heic-to/dist/csp/heic-to.min.js', options.outdir + '/heic-decoder.js')
await copyFile('node_modules/heic-to/LICENSE', options.outdir + '/heic-decoder.LICENSE')

if (watch) {
    await (await context(options)).watch()
} else {
    await build(options)
}
