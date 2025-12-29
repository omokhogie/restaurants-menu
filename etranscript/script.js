// Login simulation
document.getElementById("loginForm")?.addEventListener("submit", function (e) {
    e.preventDefault();
    // Normally, validate from backend
    window.location.href = "dashboard.html";
  });
  
  // Modal logic
  function openRequestForm() {
    document.getElementById("requestModal").style.display = "block";
  }
  function closeRequestForm() {
    document.getElementById("requestModal").style.display = "none";
  }
  
  // Handle transcript form
  document.getElementById("transcriptForm")?.addEventListener("submit", function (e) {
    e.preventDefault();
    const table = document.getElementById("requestTable");
    const row = table.insertRow();
    row.innerHTML = `<td>${new Date().toLocaleDateString()}</td><td>Pending</td>`;
    closeRequestForm();
  });
  