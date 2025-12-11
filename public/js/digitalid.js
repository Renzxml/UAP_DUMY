    // Function to toggle between front and back of the card
  function showFront() {
    document.getElementById("digitalIdCard").classList.remove("flip");

    // Highlight buttons
    document.getElementById("btnFront").classList.add("btn-success");
    document.getElementById("btnFront").classList.remove("btn-outline-success");

    document.getElementById("btnBack").classList.remove("btn-success");
    document.getElementById("btnBack").classList.add("btn-outline-success");
  }

  function showBack() {
    document.getElementById("digitalIdCard").classList.add("flip");

    // Highlight buttons
    document.getElementById("btnBack").classList.add("btn-success");
    document.getElementById("btnBack").classList.remove("btn-outline-success");

    document.getElementById("btnFront").classList.remove("btn-success");
    document.getElementById("btnFront").classList.add("btn-outline-success");
  }
