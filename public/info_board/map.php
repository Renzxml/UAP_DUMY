<?php
// map.php
?><!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Map selector</title>
    <style>
        :root{--gap:20px}
        *{box-sizing:border-box}
        html,body{height:100%;margin:0;font-family:system-ui,Segoe UI,Roboto,"Helvetica Neue",Arial}
        body{display:flex;align-items:center;justify-content:center;background:#f3f4f6;padding:30px}
        .wrap{display:flex;gap:var(--gap);width:100%;max-width:1100px}
        .map-btn{
            flex:1;
            min-height:320px;
            display:flex;
            align-items:center;
            justify-content:center;
            color:#fff;
            text-decoration:none;
            font-size:2.25rem;
            font-weight:700;
            border-radius:12px;
            background-color:#111;
            background-size:cover;
            background-position:center;
            position:relative;
            overflow:hidden;
            box-shadow:0 8px 30px rgba(0,0,0,0.25);
            transition:transform .18s ease, box-shadow .18s ease;
            text-shadow:0 2px 8px rgba(0,0,0,0.6);
        }
        .map-btn::before{
            content:"";
            position:absolute;inset:0;
            background:linear-gradient(to top, rgba(0,0,0,0.45), rgba(0,0,0,0.05));
            transition:background .18s ease;
        }
        .map-btn span{position:relative;z-index:2;padding:12px 18px;border-radius:8px;background:rgba(0,0,0,0.25)}
        .map-btn:hover{transform:translateY(-6px);box-shadow:0 18px 40px rgba(0,0,0,0.35)}
        /* Replace these URLs with your actual images */
        .south{background-image:url('assets/b&wucc.jpg');}
        .north{background-image:url('assets/north.jpg');}

        @media (max-width:800px){
            .wrap{flex-direction:column}
            .map-btn{min-height:220px;font-size:1.6rem}
        }

        .back-btn{
            position:fixed;
            left:20px;
            top:20px;
            z-index:999;
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:8px 12px;
            background:rgba(0,0,0,0.6);
            color:#fff;
            text-decoration:none;
            border-radius:8px;
            box-shadow:0 6px 18px rgba(0,0,0,0.25);
            font-weight:600;
            backdrop-filter: blur(4px);
        }
        .back-btn svg{width:18px;height:18px;opacity:0.98}
        .back-btn:focus{outline:2px solid rgba(255,255,255,0.12);outline-offset:2px}
        @media (max-width:800px){ .back-btn{left:12px;top:12px;padding:6px 10px} }
    </style>
</head>
<body>

    <a class="back-btn" href="javascript:history.back()" aria-label="Go back">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="15 18 9 12 15 6"></polyline>
        </svg>
        <span>Back</span>
    </a>

    <div><?php include 'floating-icons.php'; ?></div>

    <main class="wrap" role="main" aria-label="Map selection">
        <a class="map-btn south" href="ucc_south_map.php" aria-label="Open South map">
            <span>South</span>
        </a>

        <a class="map-btn north" href="ucc_north_map.php" aria-label="Open North map">
            <span>North</span>
        </a>
    </main>
</body>
</html>