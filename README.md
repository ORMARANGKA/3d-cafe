# 3D Coffee

Website profesional untuk UMKM **3D Coffee**, kafe di Ende, Nusa Tenggara Timur.

## Stack

- Next.js (App Router)
- TypeScript
- Tailwind CSS
- ESLint
- npm

## Fitur yang direncanakan

- Landing page
- Halaman artikel/blog dan detail artikel
- Login admin
- Dashboard admin (CRUD artikel & pengelolaan info kafe)
- Integrasi Supabase (tahap berikutnya)
- Deployment ke Vercel

## Persyaratan

- Node.js 20+ (disarankan LTS)
- npm

## Menjalankan proyek

```bash
npm install
npm run dev
```

Buka [http://localhost:3000](http://localhost:3000).

## Script lain

```bash
npm run build   # build produksi
npm run start   # jalankan hasil build
npm run lint    # periksa lint
```

## Struktur utama

```text
src/
  app/           # App Router (halaman & layout)
  components/    # Komponen UI bersama
  lib/           # Utilitas & helper
  types/         # Tipe TypeScript bersama
```
