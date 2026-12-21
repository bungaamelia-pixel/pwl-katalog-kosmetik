<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Katalog Kosmetik</title>
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
<style>
  :root {
    --ink:#3b2a54; --soft:#75609a; --line:#e6d6f8; --accent:#8b5cc7; --deep:#6b3fa8;
  }
  * { box-sizing:border-box; }
  html, body { margin:0; }
  body {
    min-height:100vh; overflow-x:hidden; position:relative;
    background:linear-gradient(160deg,#f8f2fe 0%,#efe3fb 55%,#e6d4f8 100%) fixed;
    color:var(--ink); font-family:'Nunito',system-ui,sans-serif;
  }

  /* Bunga lili latar belakang */
  .bg-lily { position:fixed; background:url('/lily.svg') no-repeat center/contain; pointer-events:none; z-index:0; }
  .l1 { width:440px; height:440px; top:-110px; left:-120px; opacity:.6;  transform:rotate(-15deg); }
  .l2 { width:540px; height:540px; top:28%;    right:-190px; opacity:.5; transform:rotate(20deg); }
  .l3 { width:380px; height:380px; bottom:-120px; left:6%; opacity:.55; transform:rotate(8deg); }
  .l4 { width:210px; height:210px; top:58%; left:-70px; opacity:.5; transform:rotate(-30deg); }

  main { position:relative; z-index:1; max-width:1060px; margin:0 auto; padding:48px 20px 40px; }

  /* Header */
  .hero { text-align:center; margin-bottom:38px; }
  .crest { width:120px; height:120px; filter:drop-shadow(0 8px 14px rgba(139,92,199,.25)); }
  h1 {
    font-family:'Cormorant Garamond',Georgia,serif; font-weight:700;
    font-size:clamp(2.6rem,7vw,4.2rem); margin:6px 0 4px; letter-spacing:.5px; color:var(--ink);
  }
  .tag { margin:0; color:var(--soft); font-size:1.05rem; }
  .divider { display:flex; align-items:center; justify-content:center; gap:12px; margin:22px auto 0; max-width:320px; }
  .divider span { flex:1; height:1px; background:linear-gradient(90deg,transparent,#c4a1f0); }
  .divider span:last-child { background:linear-gradient(270deg,transparent,#c4a1f0); }
  .divider i { width:9px; height:9px; border-radius:50%; background:var(--accent); box-shadow:0 0 0 5px rgba(139,92,199,.15); }

  /* Judul bagian */
  .section-head { display:flex; align-items:center; justify-content:space-between; margin:0 4px 18px; }
  .section-head h2 { font-family:'Cormorant Garamond',Georgia,serif; font-size:1.9rem; margin:0; }
  .count { background:#fff; border:1px solid var(--line); color:var(--deep); font-weight:600; font-size:.85rem;
           padding:6px 14px; border-radius:999px; }

  /* Kartu produk */
  .grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:24px; }
  .card {
    background:rgba(255,255,255,.92); border:1px solid var(--line); border-radius:24px; overflow:hidden;
    box-shadow:0 10px 30px rgba(139,92,199,.12);
    transition:transform .25s ease, box-shadow .25s ease;
  }
  .card:hover { transform:translateY(-6px); box-shadow:0 18px 40px rgba(139,92,199,.22); }
  .photo { background:radial-gradient(circle at 50% 40%,#fff 0%,#faf5ff 100%); aspect-ratio:1; padding:22px; }
  .photo img { width:100%; height:100%; object-fit:contain; display:block; }
  .info { padding:16px 20px 20px; border-top:1px solid var(--line); }
  .brand { display:inline-block; background:#f3e8ff; color:var(--deep); font-size:.75rem; font-weight:700;
           padding:4px 12px; border-radius:999px; }
  .info h3 { margin:10px 0 8px; font-size:1.08rem; font-weight:700; }
  .price { color:var(--accent); font-weight:700; font-size:1.15rem; }

  .empty { grid-column:1/-1; text-align:center; color:var(--soft); padding:40px 0; }
  footer { text-align:center; margin-top:48px; color:var(--soft); font-size:.9rem; }

  @media (max-width:560px) {
    .l1 { width:300px; height:300px; } .l2 { width:340px; height:340px; right:-150px; }
    .crest { width:96px; height:96px; }
  }
  @media (prefers-reduced-motion:reduce) { .card { transition:none; } .card:hover { transform:none; } }
</style>
</head>
<body>
  <div class="bg-lily l1"></div>
  <div class="bg-lily l2"></div>
  <div class="bg-lily l3"></div>
  <div class="bg-lily l4"></div>

  <main>
    <header class="hero">
      <img class="crest" src="/lily.svg" alt="">
      <h1>Katalog Kosmetik</h1>
      <p class="tag">Pilihan kecantikan Wardah untuk harimu</p>
      <div class="divider"><span></span><i></i><span></span></div>
    </header>

    <div class="section-head">
      <h2>Koleksi Pilihan</h2>
      <span class="count">{{ $cosmetics->count() }} produk</span>
    </div>

    <div class="grid">
      @forelse ($cosmetics as $c)
        <article class="card">
          <div class="photo">
            <img src="{{ $c->image ? asset($c->image) : '/lily.svg' }}" alt="{{ $c->name }}">
          </div>
          <div class="info">
            <span class="brand">{{ $c->brand }}</span>
            <h3>{{ $c->name }}</h3>
            <div class="price">Rp {{ number_format($c->price, 0, ',', '.') }}</div>
          </div>
        </article>
      @empty
        <p class="empty">Belum ada produk.</p>
      @endforelse
    </div>

    <footer>Katalog Kosmetik · Bunga Amelia</footer>
  </main>
</body>
</html>