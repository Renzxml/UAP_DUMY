<?php
// admin.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Admin — Rooms & Paths Control</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="assets/style.css" />
  <style>
    .path-point {
      fill: #e43f5a;
      stroke: #fff;
      stroke-width: 2;
      cursor: pointer;
    }
    .path-line {
      fill: none;
      stroke: #2b7be4;
      stroke-width: 3;
      stroke-linejoin: round;
      stroke-linecap: round;
    }
    .coords small {
      display: block;
      margin-top: 5px;
      color: #666;
    }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <h1>Admin — Manage Rooms & Path Routes</h1>
    </header>

    <main class="admin">
      <section class="left">
        <h2>Add / Edit Room</h2>
        <form id="roomForm">
          <input type="hidden" id="roomId" />
          <label>Name<br><input id="roomName" required></label><br>
          <label>Description<br><textarea id="roomDesc"></textarea></label><br>

          <label>Coordinates (Click the map to capture)</label>
          <div class="coords">
            <label>X: <input id="roomX" required></label>
            <label>Y: <input id="roomY" required></label>
            <small>Click on map to set coordinates</small>
          </div>

          <div class="form-actions">
            <button type="submit">Save Room</button>
            <button type="button" id="clearBtn">Clear</button>
          </div>
        </form>

        <h3>Existing Rooms</h3>
        <div id="roomsList"></div>
      </section>

      <section class="right">
        <h2>Map — Click to set Room or Path Points</h2>
        <div class="map-wrap admin-map">
          <img id="adminMapImg" src="assets/map.png" alt="Floor map" />
          <svg id="adminSvg" class="map-svg" preserveAspectRatio="xMinYMin meet"></svg>
        </div>
        <div class="hint">
          <strong>Left click</strong> = add path point<br>
          <strong>Shift + click</strong> = remove last point<br>
          <button id="savePathBtn" disabled>Save Path</button>
        </div>
      </section>
    </main>
  </div>

  <script src="assets/script.js"></script>
  <script>
    let pathPoints = [];
    const svg = document.getElementById('adminSvg');
    const img = document.getElementById('adminMapImg');
    const savePathBtn = document.getElementById('savePathBtn');

    // Initialize
    window.addEventListener('DOMContentLoaded', () => {
      initAdminMap();
      attachPathEditor();
    });

    function attachPathEditor() {
      img.addEventListener('click', e => {
        const rect = img.getBoundingClientRect();
        const scaleX = img.naturalWidth / rect.width;
        const scaleY = img.naturalHeight / rect.height;
        const x = (e.clientX - rect.left) * scaleX;
        const y = (e.clientY - rect.top) * scaleY;

        if (e.shiftKey) {
          pathPoints.pop(); // remove last
        } else {
          pathPoints.push({ x, y });
        }

        drawPathPoints();
        savePathBtn.disabled = pathPoints.length === 0;
      });

      savePathBtn.addEventListener('click', async () => {
        const roomId = document.getElementById('roomId').value;
        if (!roomId) {
          alert('Please select or save a room first.');
          return;
        }

        const res = await fetch('api/save_room_path.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            room_id: roomId,
            path_points: pathPoints
          })
        });

        const data = await res.json();
        if (data.success) {
          alert('Path saved successfully!');
          pathPoints = [];
          drawPathPoints();
          savePathBtn.disabled = true;
        } else {
          alert('Error: ' + data.error);
        }
      });
    }

    function drawPathPoints() {
      while (svg.firstChild) svg.removeChild(svg.firstChild);

      // Draw line
      if (pathPoints.length > 1) {
        const polyline = document.createElementNS('http://www.w3.org/2000/svg', 'polyline');
        const pointsStr = pathPoints.map(p => `${p.x},${p.y}`).join(' ');
        polyline.setAttribute('points', pointsStr);
        polyline.setAttribute('class', 'path-line');
        svg.appendChild(polyline);
      }

      // Draw circles
      pathPoints.forEach(p => {
        const circle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
        circle.setAttribute('cx', p.x);
        circle.setAttribute('cy', p.y);
        circle.setAttribute('r', 6);
        circle.setAttribute('class', 'path-point');
        svg.appendChild(circle);
      });
    }
  </script>
</body>
</html>
