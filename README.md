# Roseusse Portfolio API

Laravel API for the portfolio. The free deployment uses Render's Free web service with Supabase Free for PostgreSQL and public image storage.

## Deploy for free

1. Create a Supabase Free project. Use its PostgreSQL **Session Pooler** connection string (IPv4-compatible) for `DB_URL`.
2. In Supabase Storage, create a public bucket named `portfolio-media`. Note the project URL and service-role key; the backend uses them only for server-side Storage REST requests.
3. Import this repository into Render as a Blueprint. Select the Free plan and set the `APP_KEY`, `DB_URL`, `SUPABASE_URL`, `SUPABASE_SERVICE_ROLE_KEY`, and `CORS_ALLOWED_ORIGINS` values when prompted. Generate `APP_KEY` locally with `php artisan key:generate --show`; never commit or share the service-role key.
4. Deploy. The container runs Laravel migrations at startup. No Render database or persistent disk is provisioned.
5. In Vercel, set `VITE_API_URL` to the Render API URL followed by `/api`, then redeploy.

The Render free API sleeps after 15 minutes without traffic and its local filesystem is ephemeral. Supabase Free currently includes 500 MB of database and 1 GB of file storage; inactive projects can pause after a week. These free-tier limits mean cold starts and quotas apply. Uploaded images go to the public Supabase bucket, not Render's temporary filesystem.

## Copy existing local data

The copy command reads only the configured MySQL database named `video_portfolio`. It transfers users, categories, projects, testimonials, contact messages, profile/site settings, and skills. It refuses to copy if the source is not that database, if a required table is missing, or if any destination data table is non-empty. Access tokens and temporary cache/session/queue data are intentionally excluded.

After the Render API has deployed and run its migrations, run this from the backend directory on the computer that can access the local MySQL database:

```powershell
php -d extension=php_pdo_pgsql.dll artisan portfolio:migrate-data-to-supabase
```

At the hidden prompt, enter the Supabase Session Pooler URL. Do not put that URL in Git or share it in chat. The command keeps it in memory only and reports row counts, not records. It never writes to the local source database.

After the data copy, sign in to the admin, open the profile editor, and upload the existing `storage/app/public/profile/roseusse-profile.jpg` from the local project. Future uploads will use Supabase Storage.
