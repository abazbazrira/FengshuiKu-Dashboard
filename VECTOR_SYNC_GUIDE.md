# Knowledge Vector Sync Integration Guide

## 🏗️ Architecture

1.  **CMS (Laravel)**: Admin clicks "Sync". The system extracts data and sends it to the `knowledge_vectors` table in Supabase.
2.  **Supabase (PostgreSQL)**: Stores the raw knowledge data.
3.  **Database Webhook**: Detects new/updated rows and triggers an Edge Function.
4.  **Edge Function**: Receives data, calls OpenAI to generate an embedding, and saves the vector back to the database.

---

## 🚀 Setup Instructions

### 1. Supabase Database Configuration

First, create the required table and extension in your Supabase project.

Run the SQL file located at `database/supabase_dual_tables.sql` in the **Supabase SQL Editor**.

You can copy the content from the file or run it directly if you have CLI access.

### 2. CMS Environment Configuration

Add your Supabase database credentials to the `.env` file in the CMS:

```env
# Supabase Connection (Vector DB)
# Get from: Supabase Dashboard > Project Settings > Database
SUPABASE_DB_HOST=db.xxxxxxxxxxxx.supabase.co
SUPABASE_DB_PORT=5432
SUPABASE_DB_DATABASE=postgres
SUPABASE_DB_USERNAME=postgres
SUPABASE_DB_PASSWORD=your-database-password
```

### 3. Deploy Supabase Edge Function

The Edge Function handles the actual AI vectorization using **Gemini**.

1.  **Install/Login to Supabase CLI** (on your local machine):

    ```bash
    npx supabase login
    ```

2.  **Deploy the Function**:
    Run this command from the CMS root directory:

    ```bash
    npx supabase functions deploy embed-knowledge --project-ref [YOUR_PROJECT_REF]
    ```

    _Note: Find your Project Ref in your Supabase Dashboard URL: `app.supabase.com/project/[project-ref]`_

3.  **Set API Keys and Provider**:

    ```bash
    # Choose provider: 'gemini' (default) or 'openai'
    npx supabase secrets set EMBEDDING_PROVIDER=gemini --project-ref [YOUR_REF]

    # For Gemini (768 dimensions):
    npx supabase secrets set GEMINI_API_KEY=AIzaSy... --project-ref [YOUR_REF]

    # For OpenAI (1536 dimensions):
    npx supabase secrets set OPENAI_API_KEY=sk-... --project-ref [YOUR_REF]
    ```

> [!IMPORTANT]
> The database `embedding` column dimension MUST match your provider:
>
> - Gemini: `vector(768)`
> - OpenAI: `vector(1536)`
>
> If switching providers, drop and recreate the table with the correct dimension.

### 4. Enable Database Webhooks

You need to enable the webhook for **BOTH** tables if you plan to use both.

1.  **Create Hook for Gemini**:
    - Table: `knowledge_vectors_gemini`
    - Events: `INSERT`, `UPDATE`
    - Function: `embed-knowledge`

2.  **Create Hook for OpenAI**:
    - Table: `knowledge_vectors_openai`
    - Events: `INSERT`, `UPDATE`
    - Function: `embed-knowledge`

---

## 📝 Usage & Automatic Sync

The system is configured to sync knowledge to **ALL** supported vector tables simultaneously. There is no need to switch providers in the `.env` file for syncing.

When you click **Sync** in the CMS:

1.  The `VectorSyncService` pushes data to both:
    - `knowledge_vectors_gemini`
    - `knowledge_vectors_openai`
2.  The Supabase Edge Function (`embed-knowledge`) triggers for _each_ table insert/update.
3.  It generates the appropriate embedding (Gemini or OpenAI) based on which table triggered the event.

This ensures your knowledge base is ready for retrieval using either AI provider without manual reconfiguration! 🚀

## 🔍 Verification

To verify that vectors are being generated:

1.  Sync an item in the CMS.
2.  Go to your Supabase **Table Editor**.
3.  Open the `knowledge_vectors` table.
4.  Check the `embedding` column. It should be populated with a vector array (e.g., `[0.012, -0.045, ...]`) instead of `NULL`.

---

## 🛠️ Troubleshooting

- **"Sync failed: Connection refused"**: Check your `SUPABASE_DB_HOST` and password in `.env`.
- **"Relation knowledge_vectors does not exist"**: You forgot to run the SQL from Step 1.
- **Embedding is always NULL**:
    - Check Supabase Edge Function logs in the dashboard.
    - Ensure OpenAI API Key is set in Supabase Secrets.
    - Ensure the Webhook is enabled for both INSERT and UPDATE events.
