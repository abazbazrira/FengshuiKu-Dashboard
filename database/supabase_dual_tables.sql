-- Enable pgvector (if not already enabled)
CREATE EXTENSION IF NOT EXISTS vector;

-- Drop old table if it exists (legacy)
-- DROP TABLE IF EXISTS knowledge_vectors CASCADE;

-- 1. Create Gemini Table (768 dimensions)
CREATE TABLE IF NOT EXISTS knowledge_vectors_gemini (
    id BIGSERIAL PRIMARY KEY,
    knowledge_id BIGINT UNIQUE NOT NULL,
    title VARCHAR(255) NOT NULL,
    type VARCHAR(50) NOT NULL,
    content TEXT,
    file_url VARCHAR(255),
    file_path VARCHAR(255),
    is_active BOOLEAN DEFAULT true,
    metadata JSONB,
    embedding vector(768), 
    created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW(),
    updated_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS knowledge_vectors_gemini_knowledge_id_idx ON knowledge_vectors_gemini(knowledge_id);
CREATE INDEX IF NOT EXISTS knowledge_vectors_gemini_embedding_idx ON knowledge_vectors_gemini 
USING hnsw (embedding vector_cosine_ops);


-- 2. Create OpenAI Table (1536 dimensions)
CREATE TABLE IF NOT EXISTS knowledge_vectors_openai (
    id BIGSERIAL PRIMARY KEY,
    knowledge_id BIGINT UNIQUE NOT NULL,
    title VARCHAR(255) NOT NULL,
    type VARCHAR(50) NOT NULL,
    content TEXT,
    file_url VARCHAR(255),
    file_path VARCHAR(255),
    is_active BOOLEAN DEFAULT true,
    metadata JSONB,
    embedding vector(1536), 
    created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW(),
    updated_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS knowledge_vectors_openai_knowledge_id_idx ON knowledge_vectors_openai(knowledge_id);
CREATE INDEX IF NOT EXISTS knowledge_vectors_openai_embedding_idx ON knowledge_vectors_openai 
USING hnsw (embedding vector_cosine_ops);


-- =====================================================
-- MATCH_KNOWLEDGE FUNCTION (supports both tables dynamically)
-- =====================================================

-- Function for Gemini table (768 dimensions)
CREATE OR REPLACE FUNCTION match_knowledge_gemini (
  query_embedding vector(768),
  match_threshold float DEFAULT 0.5,
  match_count int DEFAULT 10
)
RETURNS TABLE (
  id bigint,
  knowledge_id bigint,
  title varchar(255),
  type varchar(50),
  content text,
  file_url varchar(255),
  file_path varchar(255),
  is_active boolean,
  metadata jsonb,
  similarity float
)
LANGUAGE plpgsql
AS $$
BEGIN
  RETURN QUERY
  SELECT
    kv.id,
    kv.knowledge_id,
    kv.title,
    kv.type,
    kv.content,
    kv.file_url,
    kv.file_path,
    kv.is_active,
    kv.metadata,
    1 - (kv.embedding <=> query_embedding) AS similarity
  FROM knowledge_vectors_gemini kv
  WHERE kv.is_active = true
    AND 1 - (kv.embedding <=> query_embedding) > match_threshold
  ORDER BY kv.embedding <=> query_embedding
  LIMIT match_count;
END;
$$;


-- Function for OpenAI table (1536 dimensions)
CREATE OR REPLACE FUNCTION match_knowledge_openai (
  query_embedding vector(1536),
  match_threshold float DEFAULT 0.5,
  match_count int DEFAULT 10
)
RETURNS TABLE (
  id bigint,
  knowledge_id bigint,
  title varchar(255),
  type varchar(50),
  content text,
  file_url varchar(255),
  file_path varchar(255),
  is_active boolean,
  metadata jsonb,
  similarity float
)
LANGUAGE plpgsql
AS $$
BEGIN
  RETURN QUERY
  SELECT
    kv.id,
    kv.knowledge_id,
    kv.title,
    kv.type,
    kv.content,
    kv.file_url,
    kv.file_path,
    kv.is_active,
    kv.metadata,
    1 - (kv.embedding <=> query_embedding) AS similarity
  FROM knowledge_vectors_openai kv
  WHERE kv.is_active = true
    AND 1 - (kv.embedding <=> query_embedding) > match_threshold
  ORDER BY kv.embedding <=> query_embedding
  LIMIT match_count;
END;
$$;


-- Main dispatcher function (calls appropriate function based on table_name)
CREATE OR REPLACE FUNCTION match_knowledge (
  query_embedding vector,
  table_name text DEFAULT 'knowledge_vectors_gemini',
  match_threshold float DEFAULT 0.5,
  match_count int DEFAULT 10
)
RETURNS TABLE (
  id bigint,
  knowledge_id bigint,
  title varchar(255),
  type varchar(50),
  content text,
  file_url varchar(255),
  file_path varchar(255),
  is_active boolean,
  metadata jsonb,
  similarity float
)
LANGUAGE plpgsql
AS $$
BEGIN
  IF table_name = 'knowledge_vectors_openai' THEN
    RETURN QUERY SELECT * FROM match_knowledge_openai(query_embedding::vector(1536), match_threshold, match_count);
  ELSE
    RETURN QUERY SELECT * FROM match_knowledge_gemini(query_embedding::vector(768), match_threshold, match_count);
  END IF;
END;
$$;
