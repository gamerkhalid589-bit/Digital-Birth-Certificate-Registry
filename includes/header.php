<?php
// $pageTitle and $activeNav should be set by the including page
if (!isset($pageTitle)) $pageTitle = "Digital Birth Certificate Registry";
if (!isset($activeNav)) $activeNav = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($pageTitle); ?> — Digital Birth Certificate Registry</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700;9..144,900&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
<style>
  :root{
    --ink:#1c2621;
    --ink-soft:#4a564d;
    --paper:#f5efe0;
    --paper-raised:#fbf8ee;
    --line:#ddd3b4;
    --green:#123a29;
    --green-2:#1c5238;
    --green-tint:#e7ede5;
    --brass:#a1782f;
    --brass-light:#cf9e4d;
    --red:#8c3f2f;
    --red-tint:#f3e6e0;
    --gold-tint:#f4e9cf;
    --radius:3px;
    --shadow:0 1px 2px rgba(28,38,33,.06), 0 6px 20px -8px rgba(28,38,33,.18);
  }
  *{ box-sizing:border-box; }
  html{ -webkit-font-smoothing:antialiased; }
  body{
    margin:0;
    background:
      linear-gradient(var(--paper),var(--paper)) fixed,
      repeating-linear-gradient(transparent, transparent 27px, rgba(28,38,33,.028) 28px) fixed;
    color:var(--ink);
    font-family:'Inter',system-ui,sans-serif;
    font-size:15.5px;
    line-height:1.5;
    min-height:100vh;
    display:flex;
    flex-direction:column;
  }
  h1,h2,h3,.display{ font-family:'Fraunces',serif; font-weight:700; letter-spacing:-.01em; margin:0; }
  a{ color:var(--green-2); }
  .mono{ font-family:'IBM Plex Mono',monospace; }

  /* ---------- Topbar ---------- */
  .topbar{
    background:
      radial-gradient(120% 220% at 8% 0%, rgba(207,158,77,.16), transparent 55%),
      linear-gradient(155deg, var(--green) 0%, #0d2b1e 100%);
    color:#f0ece0;
    border-bottom:3px solid var(--brass);
    box-shadow:0 4px 18px -6px rgba(0,0,0,.35);
  }
  .topbar-inner{
    max-width:1120px; margin:0 auto; padding:18px 28px;
    display:flex; align-items:center; justify-content:space-between; gap:24px; flex-wrap:wrap;
  }
  .brand{ display:flex; align-items:center; gap:14px; }
  .seal{
    width:46px; height:46px; border-radius:50%;
    border:1.5px solid rgba(207,158,77,.85);
    display:flex; align-items:center; justify-content:center;
    position:relative; flex:none;
    background:radial-gradient(circle at 35% 30%, rgba(207,158,77,.25), transparent 70%);
  }
  .seal::before{ content:""; position:absolute; inset:4px; border:1px dashed rgba(207,158,77,.55); border-radius:50%; }
  .seal svg{ width:20px; height:20px; fill:var(--brass-light); position:relative; }
  .brand-text .title{ font-family:'Fraunces',serif; font-weight:700; font-size:1.28rem; line-height:1.15; }
  .brand-text .subtitle{ font-size:.72rem; letter-spacing:.14em; text-transform:uppercase; color:#c9c0a4; margin-top:3px; }

  nav.mainnav{ display:flex; gap:4px; flex-wrap:wrap; }
  nav.mainnav a{
    text-decoration:none; color:#e7e2d1; font-size:.85rem; font-weight:600;
    padding:8px 14px; border-radius:2px; letter-spacing:.01em;
    border:1px solid transparent;
    transition:background .15s ease, border-color .15s ease;
  }
  nav.mainnav a:hover{ background:rgba(255,255,255,.06); }
  nav.mainnav a.active{ background:rgba(207,158,77,.14); border-color:rgba(207,158,77,.5); color:#f6ecd2; }

  /* ---------- Layout ---------- */
  main.wrap{ max-width:1120px; margin:0 auto; padding:40px 28px 64px; flex:1; width:100%; }
  .eyebrow{
    font-size:.72rem; font-weight:600; letter-spacing:.16em; text-transform:uppercase;
    color:var(--brass); margin-bottom:6px; display:block;
  }
  .page-head{ margin-bottom:32px; }
  .page-head h1{ font-size:1.9rem; }
  .page-head p{ color:var(--ink-soft); margin-top:6px; font-size:.95rem; }

  /* ---------- Panels / cards ---------- */
  .panel{
    background:var(--paper-raised);
    border:1px solid var(--line);
    border-radius:var(--radius);
    box-shadow:var(--shadow);
  }
  .panel-head{
    display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap;
    padding:20px 24px; border-bottom:1px solid var(--line);
  }
  .panel-body{ padding:24px; }
  .section-title{ font-family:'Fraunces',serif; font-weight:700; font-size:1.15rem; }

  /* ---------- Stamp / stat badges ---------- */
  .stat-row{ display:grid; grid-template-columns:repeat(auto-fit,minmax(210px,1fr)); gap:18px; }
  .stamp-card{
    background:var(--paper-raised); border:1px solid var(--line); border-radius:var(--radius);
    padding:22px 20px; box-shadow:var(--shadow);
    display:flex; align-items:center; gap:16px;
  }
  .stamp{
    flex:none; width:64px; height:64px; border-radius:50%;
    border:2px dashed var(--brass);
    display:flex; align-items:center; justify-content:center;
    transform:rotate(-6deg);
    color:var(--green);
    background:var(--gold-tint);
  }
  .stamp span{ font-family:'IBM Plex Mono',monospace; font-weight:600; font-size:1.15rem; }
  .stamp-card .label{ font-size:.72rem; text-transform:uppercase; letter-spacing:.1em; color:var(--ink-soft); font-weight:600; }
  .stamp-card .value{ font-family:'Fraunces',serif; font-size:1.7rem; font-weight:700; margin-top:2px; }
  .stamp-card.pending .stamp{ border-color:var(--red); color:var(--red); background:var(--red-tint); }

  /* ---------- Forms ---------- */
  .field{ margin-bottom:18px; }
  .field label{ display:block; font-size:.82rem; font-weight:600; color:var(--ink); margin-bottom:6px; }
  .field .hint{ font-size:.72rem; color:var(--ink-soft); margin-top:5px; }
  .field-row{ display:grid; grid-template-columns:1fr 1fr; gap:16px; }
  input[type=text], input[type=date], select, textarea{
    width:100%; padding:10px 12px; font-size:.92rem; font-family:'Inter',sans-serif;
    border:1px solid var(--line); border-radius:2px; background:#fff; color:var(--ink);
  }
  input:focus, select:focus, textarea:focus{
    outline:none; border-color:var(--brass); box-shadow:0 0 0 3px rgba(161,120,47,.18);
  }
  fieldset{ border:1px solid var(--line); border-radius:var(--radius); padding:18px 18px 4px; margin:0 0 22px; }
  legend{ font-size:.72rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:var(--brass); padding:0 8px; }

  .btn{
    display:inline-flex; align-items:center; gap:8px; justify-content:center;
    font-family:'Inter',sans-serif; font-weight:600; font-size:.86rem;
    padding:11px 20px; border-radius:2px; border:1px solid transparent; cursor:pointer;
    text-decoration:none; transition:transform .08s ease, background .15s ease;
  }
  .btn:active{ transform:translateY(1px); }
  .btn-registry{ background:var(--green); color:#f4efe0; border-color:var(--green); }
  .btn-registry:hover{ background:var(--green-2); }
  .btn-outline-registry{ background:transparent; color:var(--green); border-color:var(--line); }
  .btn-outline-registry:hover{ border-color:var(--green); background:var(--green-tint); }

  .alert{ padding:14px 16px; border-radius:2px; font-size:.88rem; margin-bottom:22px; border:1px solid; }
  .alert-success{ background:var(--green-tint); border-color:#b8ccb9; color:var(--green); }
  .alert-error{ background:var(--red-tint); border-color:#dcb9ab; color:var(--red); }

  /* ---------- Ledger table ---------- */
  table.ledger{ width:100%; border-collapse:collapse; font-size:.87rem; }
  table.ledger thead th{
    text-align:left; font-size:.68rem; text-transform:uppercase; letter-spacing:.09em;
    color:var(--ink-soft); font-weight:700; padding:0 12px 10px; border-bottom:2px solid var(--ink);
  }
  table.ledger tbody tr{ border-bottom:1px solid var(--line); }
  table.ledger tbody tr:hover{ background:var(--gold-tint); }
  table.ledger td{ padding:13px 12px; vertical-align:middle; }
  .reg-no{
    font-family:'IBM Plex Mono',monospace; font-weight:600; color:var(--green);
    display:inline-block; border:1px dashed var(--brass); border-radius:20px;
    padding:3px 10px; font-size:.78rem; letter-spacing:.02em;
  }
  .status-chip{
    display:inline-block; font-size:.72rem; font-weight:600; padding:4px 10px; border-radius:20px;
    text-transform:uppercase; letter-spacing:.04em;
  }
  .status-issued{ background:var(--green-tint); color:var(--green); }
  .status-pending{ background:var(--gold-tint); color:var(--brass); }
  .status-draft{ background:#ece7d8; color:var(--ink-soft); }

  .search-form{ display:flex; gap:8px; }
  .search-form input{ min-width:220px; }

  .empty-state{ text-align:center; padding:56px 20px; color:var(--ink-soft); }
  .empty-state .glyph{ font-family:'Fraunces',serif; font-size:2rem; color:var(--brass); margin-bottom:8px; }

  footer.sitefoot{
    text-align:center; padding:22px; color:var(--ink-soft); font-size:.78rem;
    border-top:1px solid var(--line); background:var(--paper-raised);
  }

  @media (max-width: 640px){
    .field-row{ grid-template-columns:1fr; }
    .topbar-inner{ padding:16px 18px; }
    main.wrap{ padding:28px 16px 48px; }
  }
</style>
</head>
<body>

<header class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="seal">
        <svg viewBox="0 0 24 24"><path d="M12 1l2.8 6.6L22 8.3l-5.2 4.8L18.4 20 12 16l-6.4 4 1.6-6.9L2 8.3l7.2-.7z"/></svg>
      </div>
      <div class="brand-text">
        <div class="title">Digital Birth Certificate Registry</div>
        <div class="subtitle">Hargeisa General Hospital</div>
      </div>
    </div>
    <nav class="mainnav">
      <a href="index.php" class="<?php echo $activeNav==='dashboard'?'active':''; ?>">Dashboard</a>
      <a href="register.php" class="<?php echo $activeNav==='register'?'active':''; ?>">Register Birth</a>
      <a href="ledger.php" class="<?php echo $activeNav==='ledger'?'active':''; ?>">Ledger</a>
    </nav>
  </div>
</header>

<main class="wrap">