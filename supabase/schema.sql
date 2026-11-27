-- GILLD Atelier — Supabase Database & RLS Schema
-- Run this once in your Supabase SQL Editor (Project: ruhccmtqohmwgprufvff)

CREATE TABLE IF NOT EXISTS public.products (
    id TEXT PRIMARY KEY,
    title TEXT NOT NULL,
    subtitle TEXT DEFAULT 'Sculptural Leatherwork',
    brand TEXT DEFAULT 'GILLD',
    price NUMERIC(12, 2) NOT NULL,
    currency TEXT DEFAULT 'USD',
    category TEXT NOT NULL,
    condition TEXT DEFAULT 'Pristine Atelier',
    status TEXT DEFAULT 'available',
    description TEXT NOT NULL,
    craftsmanship_notes TEXT DEFAULT '',
    origin TEXT DEFAULT 'Atelier Florence, Italy',
    image_url TEXT NOT NULL,
    gallery JSONB DEFAULT '[]'::jsonb,
    materials JSONB DEFAULT '[]'::jsonb,
    threed_config JSONB DEFAULT '{}'::jsonb,
    seller_name TEXT DEFAULT 'GILLD Archive',
    seller_type TEXT DEFAULT 'Curator',
    featured BOOLEAN DEFAULT FALSE,
    views_count INTEGER DEFAULT 0,
    created_at TIMESTAMPTZ DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS public.seller_submissions (
    id TEXT PRIMARY KEY,
    bag_title TEXT NOT NULL,
    designer TEXT NOT NULL,
    category TEXT NOT NULL,
    silhouette TEXT DEFAULT 'crescent',
    estimated_price NUMERIC(12, 2) NOT NULL,
    condition TEXT NOT NULL,
    leather_type TEXT NOT NULL,
    hardware TEXT NOT NULL,
    seller_name TEXT NOT NULL,
    seller_email TEXT NOT NULL,
    seller_phone TEXT DEFAULT '',
    notes TEXT DEFAULT '',
    status TEXT DEFAULT 'under_curator_review',
    submitted_at TEXT DEFAULT ''
);

CREATE TABLE IF NOT EXISTS public.orders (
    id TEXT PRIMARY KEY,
    tx_ref TEXT NOT NULL,
    flw_transaction_id TEXT DEFAULT '',
    user_id UUID NULL,
    customer_name TEXT NOT NULL,
    customer_email TEXT NOT NULL,
    customer_phone TEXT DEFAULT '',
    shipping_address TEXT NOT NULL,
    city TEXT NOT NULL,
    country TEXT NOT NULL,
    currency TEXT DEFAULT 'USD',
    total_amount NUMERIC(12, 2) NOT NULL,
    payment_status TEXT DEFAULT 'paid',
    payment_provider TEXT DEFAULT 'flutterwave_test',
    items JSONB DEFAULT '[]'::jsonb,
    created_at TIMESTAMPTZ DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS public.keep_alive_pings (
    id INTEGER PRIMARY KEY,
    last_ping TIMESTAMPTZ DEFAULT NOW(),
    source TEXT DEFAULT 'vercel_cron',
    ping_count INTEGER DEFAULT 1
);

-- Enable Row Level Security
ALTER TABLE public.products ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.seller_submissions ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.orders ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.keep_alive_pings ENABLE ROW LEVEL SECURITY;

-- Policies
DROP POLICY IF EXISTS "Public read products" ON public.products;
CREATE POLICY "Public read products"
    ON public.products FOR SELECT
    USING (true);

DROP POLICY IF EXISTS "Service role full access products" ON public.products;
CREATE POLICY "Service role full access products"
    ON public.products FOR ALL
    USING (auth.role() = 'service_role')
    WITH CHECK (auth.role() = 'service_role');

DROP POLICY IF EXISTS "Public insert consignment submissions" ON public.seller_submissions;
CREATE POLICY "Public insert consignment submissions"
    ON public.seller_submissions FOR INSERT
    WITH CHECK (true);

DROP POLICY IF EXISTS "Service role full access submissions" ON public.seller_submissions;
CREATE POLICY "Service role full access submissions"
    ON public.seller_submissions FOR ALL
    USING (auth.role() = 'service_role')
    WITH CHECK (auth.role() = 'service_role');

DROP POLICY IF EXISTS "Authenticated read own orders" ON public.orders;
CREATE POLICY "Authenticated read own orders"
    ON public.orders FOR SELECT
    USING (auth.uid() = user_id);

DROP POLICY IF EXISTS "Authenticated insert own orders" ON public.orders;
CREATE POLICY "Authenticated insert own orders"
    ON public.orders FOR INSERT
    WITH CHECK (auth.uid() = user_id OR user_id IS NULL);

DROP POLICY IF EXISTS "Service role full access orders" ON public.orders;
CREATE POLICY "Service role full access orders"
    ON public.orders FOR ALL
    USING (auth.role() = 'service_role')
    WITH CHECK (auth.role() = 'service_role');

DROP POLICY IF EXISTS "Service role full access keep_alive" ON public.keep_alive_pings;
CREATE POLICY "Service role full access keep_alive"
    ON public.keep_alive_pings FOR ALL
    USING (auth.role() = 'service_role')
    WITH CHECK (auth.role() = 'service_role');
