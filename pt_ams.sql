--
-- PostgreSQL database dump
--

\restrict 2wP4DoaVaac4ab4JQzczJlsyGDIrgKXz1rg8sqImHUw1J1Ug8rqFQOpWhZ1qSbe

-- Dumped from database version 17.6
-- Dumped by pg_dump version 17.6

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Name: update_stok_produk(); Type: FUNCTION; Schema: public; Owner: postgres
--

CREATE FUNCTION public.update_stok_produk() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
BEGIN
    UPDATE produk
    SET stok = stok - NEW.qty
    WHERE id_produk = NEW.id_produk;

    RETURN NEW;
END;
$$;


ALTER FUNCTION public.update_stok_produk() OWNER TO postgres;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: bahan_baku; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.bahan_baku (
    id_bahan integer NOT NULL,
    nama character varying(100),
    stok integer DEFAULT 0,
    harga_beli numeric(12,2)
);


ALTER TABLE public.bahan_baku OWNER TO postgres;

--
-- Name: bahan_baku_id_bahan_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.bahan_baku_id_bahan_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.bahan_baku_id_bahan_seq OWNER TO postgres;

--
-- Name: bahan_baku_id_bahan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.bahan_baku_id_bahan_seq OWNED BY public.bahan_baku.id_bahan;


--
-- Name: customer; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.customer (
    id_customer integer NOT NULL,
    nama character varying(100),
    alamat text,
    no_hp character varying(20),
    email character varying(100),
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.customer OWNER TO postgres;

--
-- Name: customer_id_customer_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.customer_id_customer_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.customer_id_customer_seq OWNER TO postgres;

--
-- Name: customer_id_customer_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.customer_id_customer_seq OWNED BY public.customer.id_customer;


--
-- Name: daily_metrics; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.daily_metrics (
    id_metrics integer NOT NULL,
    tanggal date,
    total_sampah numeric(12,2),
    total_organik numeric(12,2),
    total_anorganik numeric(12,2),
    total_produksi numeric(12,2),
    total_penjualan numeric(12,2),
    efisiensi_rata numeric(5,2)
);


ALTER TABLE public.daily_metrics OWNER TO postgres;

--
-- Name: daily_metrics_id_metrics_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.daily_metrics_id_metrics_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.daily_metrics_id_metrics_seq OWNER TO postgres;

--
-- Name: daily_metrics_id_metrics_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.daily_metrics_id_metrics_seq OWNED BY public.daily_metrics.id_metrics;


--
-- Name: detail_pembelian; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.detail_pembelian (
    id_detail integer NOT NULL,
    id_pembelian integer,
    id_bahan integer,
    qty integer,
    harga numeric(12,2),
    subtotal numeric(12,2)
);


ALTER TABLE public.detail_pembelian OWNER TO postgres;

--
-- Name: detail_pembelian_id_detail_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.detail_pembelian_id_detail_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.detail_pembelian_id_detail_seq OWNER TO postgres;

--
-- Name: detail_pembelian_id_detail_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.detail_pembelian_id_detail_seq OWNED BY public.detail_pembelian.id_detail;


--
-- Name: detail_penjualan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.detail_penjualan (
    id_detail integer NOT NULL,
    id_penjualan integer,
    id_produk integer,
    qty integer,
    harga numeric(12,2),
    subtotal numeric(12,2)
);


ALTER TABLE public.detail_penjualan OWNER TO postgres;

--
-- Name: detail_penjualan_id_detail_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.detail_penjualan_id_detail_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.detail_penjualan_id_detail_seq OWNER TO postgres;

--
-- Name: detail_penjualan_id_detail_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.detail_penjualan_id_detail_seq OWNED BY public.detail_penjualan.id_detail;


--
-- Name: karyawan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.karyawan (
    id_karyawan integer NOT NULL,
    nama character varying(100),
    jabatan character varying(50),
    no_hp character varying(20),
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.karyawan OWNER TO postgres;

--
-- Name: karyawan_id_karyawan_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.karyawan_id_karyawan_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.karyawan_id_karyawan_seq OWNER TO postgres;

--
-- Name: karyawan_id_karyawan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.karyawan_id_karyawan_seq OWNED BY public.karyawan.id_karyawan;


--
-- Name: kategori; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.kategori (
    id_kategori integer NOT NULL,
    nama character varying(100),
    deskripsi text
);


ALTER TABLE public.kategori OWNER TO postgres;

--
-- Name: kategori_id_kategori_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.kategori_id_kategori_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.kategori_id_kategori_seq OWNER TO postgres;

--
-- Name: kategori_id_kategori_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.kategori_id_kategori_seq OWNED BY public.kategori.id_kategori;


--
-- Name: pembelian; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pembelian (
    id_pembelian integer NOT NULL,
    id_supplier integer,
    tanggal date,
    total numeric(12,2)
);


ALTER TABLE public.pembelian OWNER TO postgres;

--
-- Name: pembelian_id_pembelian_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.pembelian_id_pembelian_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.pembelian_id_pembelian_seq OWNER TO postgres;

--
-- Name: pembelian_id_pembelian_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.pembelian_id_pembelian_seq OWNED BY public.pembelian.id_pembelian;


--
-- Name: pemilahan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pemilahan (
    id_pemilahan integer NOT NULL,
    id_pengumpulan integer,
    jenis_sampah character varying(50),
    berat numeric(10,2)
);


ALTER TABLE public.pemilahan OWNER TO postgres;

--
-- Name: pemilahan_id_pemilahan_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.pemilahan_id_pemilahan_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.pemilahan_id_pemilahan_seq OWNER TO postgres;

--
-- Name: pemilahan_id_pemilahan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.pemilahan_id_pemilahan_seq OWNED BY public.pemilahan.id_pemilahan;


--
-- Name: pengumpulan_sampah; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pengumpulan_sampah (
    id_pengumpulan integer NOT NULL,
    id_karyawan integer,
    tanggal date,
    sumber character varying(100),
    berat numeric(10,2),
    status character varying(50)
);


ALTER TABLE public.pengumpulan_sampah OWNER TO postgres;

--
-- Name: pengumpulan_sampah_id_pengumpulan_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.pengumpulan_sampah_id_pengumpulan_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.pengumpulan_sampah_id_pengumpulan_seq OWNER TO postgres;

--
-- Name: pengumpulan_sampah_id_pengumpulan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.pengumpulan_sampah_id_pengumpulan_seq OWNED BY public.pengumpulan_sampah.id_pengumpulan;


--
-- Name: penjualan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.penjualan (
    id_penjualan integer NOT NULL,
    id_customer integer,
    tanggal date,
    total numeric(12,2)
);


ALTER TABLE public.penjualan OWNER TO postgres;

--
-- Name: penjualan_id_penjualan_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.penjualan_id_penjualan_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.penjualan_id_penjualan_seq OWNER TO postgres;

--
-- Name: penjualan_id_penjualan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.penjualan_id_penjualan_seq OWNED BY public.penjualan.id_penjualan;


--
-- Name: produk; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.produk (
    id_produk integer NOT NULL,
    nama_produk character varying(100),
    id_kategori integer,
    harga numeric(12,2),
    stok integer DEFAULT 0
);


ALTER TABLE public.produk OWNER TO postgres;

--
-- Name: produk_id_produk_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.produk_id_produk_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.produk_id_produk_seq OWNER TO postgres;

--
-- Name: produk_id_produk_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.produk_id_produk_seq OWNED BY public.produk.id_produk;


--
-- Name: produksi; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.produksi (
    id_produksi integer NOT NULL,
    id_pemilahan integer,
    id_produk integer,
    input numeric(10,2),
    output numeric(10,2),
    efisiensi numeric(5,2),
    tanggal date
);


ALTER TABLE public.produksi OWNER TO postgres;

--
-- Name: produksi_id_produksi_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.produksi_id_produksi_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.produksi_id_produksi_seq OWNER TO postgres;

--
-- Name: produksi_id_produksi_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.produksi_id_produksi_seq OWNED BY public.produksi.id_produksi;


--
-- Name: stok_produk_history; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.stok_produk_history (
    id_history integer NOT NULL,
    id_produk integer,
    masuk integer,
    keluar integer,
    akhir integer,
    tanggal timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.stok_produk_history OWNER TO postgres;

--
-- Name: stok_produk_history_id_history_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.stok_produk_history_id_history_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.stok_produk_history_id_history_seq OWNER TO postgres;

--
-- Name: stok_produk_history_id_history_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.stok_produk_history_id_history_seq OWNED BY public.stok_produk_history.id_history;


--
-- Name: supplier; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.supplier (
    id_supplier integer NOT NULL,
    nama character varying(100),
    alamat text,
    no_hp character varying(20),
    email character varying(100),
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.supplier OWNER TO postgres;

--
-- Name: supplier_id_supplier_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.supplier_id_supplier_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.supplier_id_supplier_seq OWNER TO postgres;

--
-- Name: supplier_id_supplier_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.supplier_id_supplier_seq OWNED BY public.supplier.id_supplier;


--
-- Name: bahan_baku id_bahan; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bahan_baku ALTER COLUMN id_bahan SET DEFAULT nextval('public.bahan_baku_id_bahan_seq'::regclass);


--
-- Name: customer id_customer; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.customer ALTER COLUMN id_customer SET DEFAULT nextval('public.customer_id_customer_seq'::regclass);


--
-- Name: daily_metrics id_metrics; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.daily_metrics ALTER COLUMN id_metrics SET DEFAULT nextval('public.daily_metrics_id_metrics_seq'::regclass);


--
-- Name: detail_pembelian id_detail; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_pembelian ALTER COLUMN id_detail SET DEFAULT nextval('public.detail_pembelian_id_detail_seq'::regclass);


--
-- Name: detail_penjualan id_detail; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_penjualan ALTER COLUMN id_detail SET DEFAULT nextval('public.detail_penjualan_id_detail_seq'::regclass);


--
-- Name: karyawan id_karyawan; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.karyawan ALTER COLUMN id_karyawan SET DEFAULT nextval('public.karyawan_id_karyawan_seq'::regclass);


--
-- Name: kategori id_kategori; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kategori ALTER COLUMN id_kategori SET DEFAULT nextval('public.kategori_id_kategori_seq'::regclass);


--
-- Name: pembelian id_pembelian; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pembelian ALTER COLUMN id_pembelian SET DEFAULT nextval('public.pembelian_id_pembelian_seq'::regclass);


--
-- Name: pemilahan id_pemilahan; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pemilahan ALTER COLUMN id_pemilahan SET DEFAULT nextval('public.pemilahan_id_pemilahan_seq'::regclass);


--
-- Name: pengumpulan_sampah id_pengumpulan; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengumpulan_sampah ALTER COLUMN id_pengumpulan SET DEFAULT nextval('public.pengumpulan_sampah_id_pengumpulan_seq'::regclass);


--
-- Name: penjualan id_penjualan; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.penjualan ALTER COLUMN id_penjualan SET DEFAULT nextval('public.penjualan_id_penjualan_seq'::regclass);


--
-- Name: produk id_produk; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produk ALTER COLUMN id_produk SET DEFAULT nextval('public.produk_id_produk_seq'::regclass);


--
-- Name: produksi id_produksi; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produksi ALTER COLUMN id_produksi SET DEFAULT nextval('public.produksi_id_produksi_seq'::regclass);


--
-- Name: stok_produk_history id_history; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.stok_produk_history ALTER COLUMN id_history SET DEFAULT nextval('public.stok_produk_history_id_history_seq'::regclass);


--
-- Name: supplier id_supplier; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.supplier ALTER COLUMN id_supplier SET DEFAULT nextval('public.supplier_id_supplier_seq'::regclass);


--
-- Name: bahan_baku bahan_baku_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bahan_baku
    ADD CONSTRAINT bahan_baku_pkey PRIMARY KEY (id_bahan);


--
-- Name: customer customer_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.customer
    ADD CONSTRAINT customer_pkey PRIMARY KEY (id_customer);


--
-- Name: daily_metrics daily_metrics_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.daily_metrics
    ADD CONSTRAINT daily_metrics_pkey PRIMARY KEY (id_metrics);


--
-- Name: detail_pembelian detail_pembelian_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_pembelian
    ADD CONSTRAINT detail_pembelian_pkey PRIMARY KEY (id_detail);


--
-- Name: detail_penjualan detail_penjualan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_penjualan
    ADD CONSTRAINT detail_penjualan_pkey PRIMARY KEY (id_detail);


--
-- Name: karyawan karyawan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.karyawan
    ADD CONSTRAINT karyawan_pkey PRIMARY KEY (id_karyawan);


--
-- Name: kategori kategori_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kategori
    ADD CONSTRAINT kategori_pkey PRIMARY KEY (id_kategori);


--
-- Name: pembelian pembelian_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pembelian
    ADD CONSTRAINT pembelian_pkey PRIMARY KEY (id_pembelian);


--
-- Name: pemilahan pemilahan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pemilahan
    ADD CONSTRAINT pemilahan_pkey PRIMARY KEY (id_pemilahan);


--
-- Name: pengumpulan_sampah pengumpulan_sampah_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengumpulan_sampah
    ADD CONSTRAINT pengumpulan_sampah_pkey PRIMARY KEY (id_pengumpulan);


--
-- Name: penjualan penjualan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.penjualan
    ADD CONSTRAINT penjualan_pkey PRIMARY KEY (id_penjualan);


--
-- Name: produk produk_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produk
    ADD CONSTRAINT produk_pkey PRIMARY KEY (id_produk);


--
-- Name: produksi produksi_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produksi
    ADD CONSTRAINT produksi_pkey PRIMARY KEY (id_produksi);


--
-- Name: stok_produk_history stok_produk_history_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.stok_produk_history
    ADD CONSTRAINT stok_produk_history_pkey PRIMARY KEY (id_history);


--
-- Name: supplier supplier_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.supplier
    ADD CONSTRAINT supplier_pkey PRIMARY KEY (id_supplier);


--
-- Name: detail_penjualan trigger_update_stok; Type: TRIGGER; Schema: public; Owner: postgres
--

CREATE TRIGGER trigger_update_stok AFTER INSERT ON public.detail_penjualan FOR EACH ROW EXECUTE FUNCTION public.update_stok_produk();


--
-- Name: detail_pembelian detail_pembelian_id_bahan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_pembelian
    ADD CONSTRAINT detail_pembelian_id_bahan_fkey FOREIGN KEY (id_bahan) REFERENCES public.bahan_baku(id_bahan);


--
-- Name: detail_pembelian detail_pembelian_id_pembelian_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_pembelian
    ADD CONSTRAINT detail_pembelian_id_pembelian_fkey FOREIGN KEY (id_pembelian) REFERENCES public.pembelian(id_pembelian);


--
-- Name: detail_penjualan detail_penjualan_id_penjualan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_penjualan
    ADD CONSTRAINT detail_penjualan_id_penjualan_fkey FOREIGN KEY (id_penjualan) REFERENCES public.penjualan(id_penjualan);


--
-- Name: detail_penjualan detail_penjualan_id_produk_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_penjualan
    ADD CONSTRAINT detail_penjualan_id_produk_fkey FOREIGN KEY (id_produk) REFERENCES public.produk(id_produk);


--
-- Name: pembelian pembelian_id_supplier_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pembelian
    ADD CONSTRAINT pembelian_id_supplier_fkey FOREIGN KEY (id_supplier) REFERENCES public.supplier(id_supplier);


--
-- Name: pemilahan pemilahan_id_pengumpulan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pemilahan
    ADD CONSTRAINT pemilahan_id_pengumpulan_fkey FOREIGN KEY (id_pengumpulan) REFERENCES public.pengumpulan_sampah(id_pengumpulan);


--
-- Name: pengumpulan_sampah pengumpulan_sampah_id_karyawan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pengumpulan_sampah
    ADD CONSTRAINT pengumpulan_sampah_id_karyawan_fkey FOREIGN KEY (id_karyawan) REFERENCES public.karyawan(id_karyawan);


--
-- Name: penjualan penjualan_id_customer_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.penjualan
    ADD CONSTRAINT penjualan_id_customer_fkey FOREIGN KEY (id_customer) REFERENCES public.customer(id_customer);


--
-- Name: produk produk_id_kategori_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produk
    ADD CONSTRAINT produk_id_kategori_fkey FOREIGN KEY (id_kategori) REFERENCES public.kategori(id_kategori);


--
-- Name: produksi produksi_id_pemilahan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produksi
    ADD CONSTRAINT produksi_id_pemilahan_fkey FOREIGN KEY (id_pemilahan) REFERENCES public.pemilahan(id_pemilahan);


--
-- Name: produksi produksi_id_produk_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produksi
    ADD CONSTRAINT produksi_id_produk_fkey FOREIGN KEY (id_produk) REFERENCES public.produk(id_produk);


--
-- Name: stok_produk_history stok_produk_history_id_produk_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.stok_produk_history
    ADD CONSTRAINT stok_produk_history_id_produk_fkey FOREIGN KEY (id_produk) REFERENCES public.produk(id_produk);


--
-- PostgreSQL database dump complete
--

\unrestrict 2wP4DoaVaac4ab4JQzczJlsyGDIrgKXz1rg8sqImHUw1J1Ug8rqFQOpWhZ1qSbe

