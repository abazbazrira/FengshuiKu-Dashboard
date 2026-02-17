import { serve } from "https://deno.land/std@0.168.0/http/server.ts";
import { createClient } from "https://esm.sh/@supabase/supabase-js@2.21.0";

console.log("Knowledge Vectorization Function Started");

interface EmbeddingResult {
    embedding: number[];
    dimensions: number;
    provider: string;
}

async function getGeminiEmbedding(text: string): Promise<EmbeddingResult> {
    const GEMINI_API_KEY = Deno.env.get("GEMINI_API_KEY");
    if (!GEMINI_API_KEY) throw new Error("GEMINI_API_KEY is not set");

    const model = "models/text-embedding-004";
    const url = `https://generativelanguage.googleapis.com/v1beta/${model}:embedContent?key=${GEMINI_API_KEY}`;

    const response = await fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            content: { parts: [{ text }] },
        }),
    });

    const data = await response.json();
    if (data.error) throw new Error(`Gemini API Error: ${data.error.message}`);

    const embedding = data.embedding?.values;
    if (!embedding) throw new Error("No embedding returned from Gemini API");

    return { embedding, dimensions: 768, provider: "gemini" };
}

async function getOpenAIEmbedding(text: string): Promise<EmbeddingResult> {
    const OPENAI_API_KEY = Deno.env.get("OPENAI_API_KEY");
    if (!OPENAI_API_KEY) throw new Error("OPENAI_API_KEY is not set");

    const response = await fetch("https://api.openai.com/v1/embeddings", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            Authorization: `Bearer ${OPENAI_API_KEY}`,
        },
        body: JSON.stringify({
            model: "text-embedding-ada-002",
            input: text,
        }),
    });

    const data = await response.json();
    if (data.error) throw new Error(`OpenAI API Error: ${data.error.message}`);

    const embedding = data.data?.[0]?.embedding;
    if (!embedding) throw new Error("No embedding returned from OpenAI API");

    return { embedding, dimensions: 1536, provider: "openai" };
}

serve(async (req) => {
    try {
        const payload = await req.json();
        const { table, record } = payload;

        // Auto-detect provider based on table name
        let provider = "gemini"; // Default
        if (table === "knowledge_vectors_openai") {
            provider = "openai";
        } else if (table === "knowledge_vectors_gemini") {
            provider = "gemini";
        } else {
            // Fallback for custom tables or legacy
            provider = Deno.env.get("EMBEDDING_PROVIDER") || "gemini";
        }

        // Use title as fallback if content is empty
        const textToEmbed = record.content || record.title || "";

        // Skip if no text or embedding already exists
        if (!textToEmbed || record.embedding) {
            console.log(
                "Skipped: No text to embed or embedding already exists"
            );
            return new Response(JSON.stringify({ message: "Skipped" }), {
                headers: { "Content-Type": "application/json" },
                status: 200,
            });
        }

        console.log(
            `Processing table '${table}' (ID: ${
                record.id
            }) using ${provider.toUpperCase()}`
        );

        // Sanitize and truncate text
        const text = textToEmbed.replace(/\n/g, " ").substring(0, 10000);

        // Get embedding based on provider
        let result: EmbeddingResult;
        if (provider === "openai") {
            result = await getOpenAIEmbedding(text);
        } else {
            result = await getGeminiEmbedding(text);
        }

        console.log(`Embedding generated: ${result.dimensions} dimensions`);

        // Update Supabase Record
        const supabaseUrl = Deno.env.get("SUPABASE_URL") ?? "";
        const supabaseKey = Deno.env.get("SUPABASE_SERVICE_ROLE_KEY") ?? "";
        const supabase = createClient(supabaseUrl, supabaseKey);

        const { error: updateError } = await supabase
            .from(table) // Use the table from payload
            .update({
                embedding: result.embedding,
                updated_at: new Date().toISOString(),
            })
            .eq("id", record.id);

        if (updateError) throw updateError;

        console.log(`Success! Updated record in ${table}`);

        return new Response(
            JSON.stringify({
                success: true,
                provider: result.provider,
                table: table,
            }),
            { headers: { "Content-Type": "application/json" }, status: 200 }
        );
    } catch (error) {
        console.error("Error:", error.message);
        return new Response(JSON.stringify({ error: error.message }), {
            headers: { "Content-Type": "application/json" },
            status: 500,
        });
    }
});
