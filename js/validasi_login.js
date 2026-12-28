// Validasi form login
function validasiLogin() {
  const username = document.getElementById("username").value;
  const password = document.getElementById("password").value;
  const pesan = document.getElementById("pesan");

  if (username === "" || password === "") {
    pesan.textContent = "Username dan password wajib diisi.";
    return false;
  }
  return true;
}

// Validasi form registrasi
function validasiRegistrasi() {
  const nama = document.getElementById("nama_lengkap").value;
  const username = document.getElementById("username").value;
  const password = document.getElementById("password").value;
  const role = document.getElementById("role").value;
  const pesan = document.getElementById("pesan");

  if (nama === "" || username === "" || password === "" || role === "") {
    pesan.textContent = "Semua isian wajib diisi.";
    return false;
  }
  return true;
}