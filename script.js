document.addEventListener("DOMContentLoaded", () => {
  const loginModal = document.getElementById("login-modal");
  const regModal = document.getElementById("registration-modal");
  const adminModal = document.getElementById("admin-login-modal");

  const loginLink = document.getElementById("login-link");
  if (loginLink) {
    loginLink.addEventListener("click", e => {
      e.preventDefault();
      loginModal.style.display = "flex";
    });
  }

  const registerLink = document.getElementById("register-link");
  if (registerLink) {
    registerLink.addEventListener("click", e => {
      e.preventDefault();
      loginModal.style.display = "none";
      regModal.style.display = "flex";
    });
  }

  const backToLogin = document.getElementById("back-to-login");
  if (backToLogin) {
    backToLogin.addEventListener("click", e => {
      e.preventDefault();
      regModal.style.display = "none";
      loginModal.style.display = "flex";
    });
  }

  const adminLoginBtn = document.querySelector("admin-login");
  if (adminLoginBtn) {
    adminLoginBtn.addEventListener("click", e => {
      e.preventDefault();
      adminModal.style.display = "flex";
    });
  }

  window.addEventListener("click", e => {
    if (e.target === loginModal) loginModal.style.display = "none";
    if (e.target === regModal) regModal.style.display = "none";
    if (e.target === adminModal) adminModal.style.display = "none";
  });

  const togglePasswordBtn = document.getElementById("toggle-password");
  const regPassword = document.getElementById("reg-password");
  if (togglePasswordBtn && regPassword) {
    togglePasswordBtn.addEventListener("click", () => {
      if (regPassword.type === "password") {
        regPassword.type = "text";
        togglePasswordBtn.textContent = "🙈";
      } else {
        regPassword.type = "password";
        togglePasswordBtn.textContent = "👁️";
      }
    });
  }

  const registrationForm = document.querySelector("registration-form");
  if (registrationForm) {
    registrationForm.addEventListener("submit", e => {
      e.preventDefault();
      const formData = new FormData(registrationForm);
      console.log("Registration data:", Object.fromEntries(formData));

      alert("Registration successful! You can now log in.");
      regModal.style.display = "none";
      loginModal.style.display = "flex";
      registrationForm.reset();
    });
  }

  const loginForm = document.getElementById("loginForm");
  if (loginForm) {
    loginForm.addEventListener("submit", e => {
      e.preventDefault();

      const username = document.getElementById("username").value.trim();
      const password = document.getElementById("password").value.trim();

      fetch("admin-login.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "username=" + encodeURIComponent(username) + "&password=" + encodeURIComponent(password)
      })
        .then(response => response.text())
        .then(data => {
          if (data.trim() === "success") {
            window.location.href = "dashboard.php";
          } else {
            document.getElementById("error").innerText = "Invalid username or password!";
          }
        })
        .catch(err => {
          document.getElementById("error").innerText = "Server error: " + err;
        });
    });
  }

  const navLinks = document.querySelectorAll(".nav-links a:not(.active)");
  navLinks.forEach(link => {
    link.addEventListener("click", e => {
      e.preventDefault();
      loginModal.style.display = "flex";
      const errorDiv = document.getElementById("login-error");
      if (errorDiv) {
        errorDiv.textContent = "You must log in first!";
        errorDiv.style.display = "block";
        setTimeout(() => { errorDiv.style.display = "none"; }, 1000);
      }
    });
  });
});
