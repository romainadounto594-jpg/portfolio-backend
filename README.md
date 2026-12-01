# Roseusse Portfolio API

Laravel API for the portfolio. Production runs on Render with PostgreSQL and a persistent disk for uploaded images.

## Local development

```bash
composer install
php artisan serve
```

## Deploy to Render

The `render.yaml` Blueprint provisions the API, PostgreSQL, and a 1 GB persistent upload disk. The API uses the Dockerfile and serves Laravel's `public` directory. The Render plan for the API must support persistent disks.

When creating the Blueprint:

1. Set `APP_KEY` to the output of `php artisan key:generate --show` (run locally; do not commit it).
2. Set `CORS_ALLOWED_ORIGINS` to the exact Vercel production origin, without a trailing slash.
3. Keep `DB_URL` linked to the Blueprint's PostgreSQL database.
4. Deploy. The pre-deploy step runs Laravel migrations; it does not seed or overwrite portfolio content.

The API health check is `/up`. Uploaded files use `/var/data`, mounted as the Render persistent disk.

## Copy existing local data

The copy command reads only the configured MySQL database named `video_portfolio`. It transfers users, categories, projects, testimonials, contact messages, profile/site settings, and skills. It refuses to copy if the source is not that database, if a required table is missing, or if any destination data table is non-empty. Access tokens and temporary cache/session/queue data are intentionally excluded.

After the Render API has deployed and run its migrations, run this from the backend directory on the computer that can access the local MySQL database:

```powershell
php -d extension=php_pdo_pgsql.dll artisan portfolio:migrate-data-to-render
```

At the hidden prompt, enter the external PostgreSQL URL from the Render database dashboard. Do not put that URL in Git or share it in chat. The command keeps it in memory only and reports row counts, not records. It never writes to the local source database.

## Move uploaded images

Uploads are intentionally excluded from Git. After the data copy, sign in to the admin, open the profile editor, and upload the existing `storage/app/public/profile/roseusse-profile.jpg` from the local project. Future uploads will be stored on the persistent Render disk.

## Configure Vercel

Set `VITE_API_URL` in the frontend's Vercel project to the deployed API URL followed by `/api`, then redeploy the frontend. Add that Vercel origin to `CORS_ALLOWED_ORIGINS` in Render if the domain changes.
