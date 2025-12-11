<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UCC Map</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            overflow: hidden;
        }

        iframe {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
            z-index: 1;
        }

        /* Floating logo (bottom-left) */
        .logo {
            position: fixed;
            bottom: 15px;
            left: 15px;
            z-index: 9999; /* Always on top */
            background: rgba(255, 255, 255, 0.8);
            border-radius: 12px;
            padding: 6px 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            user-select: none;
            pointer-events: none; /* unclickable */
        }

        .logo img {
            height: 100px;
            width: auto;
            display: block;
        }

        /* New white floating box (bottom-right) */
        .white-float {
            position: fixed;
            bottom: 0px;
            right: 0px;
            z-index: 9999;
            background: #ffffff; /* solid white */
            padding: 5px 14px;
            user-select: none;
            pointer-events: none; /* makes it non-interactive like the logo */
            color: #000;
            font-family: sans-serif;
            font-size: 14px;
        }
        .white-float{
            width: 20rem;
            text-align: center;
        }
    </style>
</head>
<body>
    <iframe
        src="https://app.mappedin.com/map/68ef8ed94b8641000b297c1d?embedded=true"
        title="Mappedin Map"
        name="Mappedin Map"
        scrolling="no"
        allow="clipboard-write 'self' https://app.mappedin.com; web-share 'self' https://app.mappedin.com; fullscreen"
        allowfullscreen
    ></iframe>

    <div><?php include 'floating-icons.php'; ?></div>

    <!-- Floating Logo (bottom-left) -->
    <div class="logo">
        <img src="assets/logo_name.png" alt="Logo">
    </div>

    <!-- Floating white box (bottom-right) -->
    <div class="white-float">
        UCC Campus Map
    </div>
</body>
</html>
