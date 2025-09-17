let selectedRole = "";

function selectRole(role, event) {
  selectedRole = role;
  const buttons = document.querySelectorAll('.role-button');
  buttons.forEach(btn => btn.classList.remove('selected'));
  event.target.classList.add('selected');
}

function next() {
  if (!selectedRole) {
    alert("Silakan pilih role terlebih dahulu!");
  } else {
    alert("Role yang dipilih: " + selectedRole);
    // Lanjutkan ke halaman berikutnya atau proses lainnya
    // Misal: window.location.href = "dashboard.html";
  }
}
