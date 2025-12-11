<style>
    /* Floating icons */
.floating-icons {
  position: fixed;
  top: 50%;
  right: 20px;
  transform: translateY(-50%);
  display: flex;
  flex-direction: column;
  gap: 15px;
  z-index: 999;
}

.floating-icons button {
  background: rgba(255,255,255,0.85);
  border: none;
  padding: 12px;
  border-radius: 50%;
  cursor: pointer;
  font-size: 1.5em;
  transition: background 0.2s;
}

.floating-icons button:hover {
  background: white;
}

/* Info modal */
.info-modal {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.6);
  display: none;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.info-content {
  background: white;
  padding: 30px;
  border-radius: 10px;
  max-width: 400px;
  text-align: center;
}

.close-info {
  background: #e74c3c;
  color: white;
  border: none;
  padding: 8px 15px;
  border-radius: 6px;
  cursor: pointer;
  margin-top: 15px;
}
</style>
<!-- floating-icons.php -->
<div class="floating-icons">
  <button onclick="window.location.href='index.php'" title="Home">🏠</button>
  <button onclick="window.location.href='map.php'" title="Map">🗺️</button>
  <button onclick="window.location.href='chatbot.php'" title="Chatbot">💬</button>
  <button id="infoBtn" title="Information">ℹ️</button>
</div>

<!-- Info modal -->
<div class="info-modal" id="infoModal">
  <div class="info-content">
    <h2>System Information</h2>
    <p>This system allows you to view announcements, maps, and interact with the chatbot for assistance.</p>
    <button class="close-info" id="closeInfo">Close</button>
  </div>
</div>

<script>
  // Info modal controls
  document.addEventListener('DOMContentLoaded', () => {
    const infoBtn = document.getElementById('infoBtn');
    const infoModal = document.getElementById('infoModal');
    const closeInfo = document.getElementById('closeInfo');

    infoBtn.onclick = () => infoModal.style.display = 'flex';
    closeInfo.onclick = () => infoModal.style.display = 'none';
    infoModal.onclick = (e) => { if (e.target === infoModal) infoModal.style.display = 'none'; };
  });
</script>
