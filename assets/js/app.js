document
  .querySelectorAll("[data-modal]")
  .forEach((b) =>
    b.addEventListener("click", () =>
      document.getElementById(b.dataset.modal)?.classList.add("show"),
    ),
  );
document.querySelectorAll(".modal-close,.modal").forEach((x) =>
  x.addEventListener("click", (e) => {
    if (e.target === x || x.classList.contains("modal-close"))
      x.closest(".modal").classList.remove("show");
  }),
);
document.querySelectorAll("[data-role]").forEach((b) =>
  b.addEventListener("click", () => {
    document
      .querySelectorAll("[data-role]")
      .forEach((x) => x.classList.remove("active"));
    b.classList.add("active");
    document.getElementById("loginRole").value = b.dataset.role;
  }),
);
document.querySelectorAll("[data-register-role]").forEach((b) =>
  b.addEventListener("click", () => {
    document
      .querySelectorAll("[data-register-role]")
      .forEach((x) => x.classList.remove("active"));
    b.classList.add("active");
    let r = b.dataset.registerRole;
    document.getElementById("registerRole").value = r;
    document
      .querySelector(".lawyer-only")
      .classList.toggle("hidden", r !== "lawyer");
  }),
);
document
  .querySelector(".menu-toggle")
  ?.addEventListener("click", (event) => {
    const menu = document.querySelector(".topbar nav");
    const isOpen = menu?.classList.toggle("open");
    event.currentTarget.setAttribute("aria-expanded", String(Boolean(isOpen)));
    event.currentTarget.setAttribute("aria-label", isOpen ? "Close menu" : "Open menu");
  });
document.querySelectorAll(".topbar nav a").forEach((link) =>
  link.addEventListener("click", () => {
    document.querySelector(".topbar nav")?.classList.remove("open");
    document.querySelector(".menu-toggle")?.setAttribute("aria-expanded", "false");
  }),
);
document.addEventListener("keydown", (event) => {
  if (event.key === "Escape") {
    document.querySelectorAll(".modal.show").forEach((modal) => modal.classList.remove("show"));
  }
});
document.querySelectorAll(".filter-input").forEach((i) =>
  i.addEventListener("input", () => {
    let q = i.value.toLowerCase();
    document
      .querySelectorAll(".lawyer-card")
      .forEach(
        (c) =>
          (c.style.display = c.innerText.toLowerCase().includes(q)
            ? ""
            : "none"),
      );
  }),
);

// Login and email OTP stay inside the same Bootstrap-style modal.
const loginForm = document.getElementById('loginForm');
const otpForm = document.getElementById('loginOtpForm');
const otpPanel = document.getElementById('loginOtpPanel');
const loginFeedback = document.getElementById('loginFeedback');
const showLoginMessage = (message, error=false) => {
  if (!loginFeedback) return;
  loginFeedback.textContent = message;
  loginFeedback.className = error ? 'alert error' : 'alert';
};
const postForm = async (url, data) => {
  const response = await fetch(url, {method:'POST', body:data, headers:{'X-Requested-With':'XMLHttpRequest'}});
  const result = await response.json();
  if (!response.ok || !result.ok) throw new Error(result.message || 'Something went wrong.');
  return result;
};
loginForm?.addEventListener('submit', async (event) => {
  event.preventDefault();
  const button = loginForm.querySelector('button[type="submit"],button:not([type])');
  if (button) { button.disabled=true; button.textContent='Please wait…'; }
  loginFeedback?.classList.add('hidden');
  try {
    const result = await postForm(loginForm.action, new FormData(loginForm));
    if (result.otp_required) {
      loginForm.classList.add('hidden');
      document.querySelector('#loginModal .role-tabs')?.classList.add('hidden');
      otpPanel?.classList.remove('hidden');
      document.getElementById('loginOtpMessage').textContent = result.message;
      document.getElementById('loginOtp')?.focus();
    } else if (result.redirect) window.location.href = result.redirect;
  } catch (error) { showLoginMessage(error.message, true); }
  finally { if (button) { button.disabled=false; button.textContent='Log In'; } }
});
otpForm?.addEventListener('submit', async (event) => {
  event.preventDefault();
  const button=otpForm.querySelector('button[type="submit"]');
  button.disabled=true; button.textContent='Verifying…';
  try {
    const result=await postForm(`${window.LEGALCONNECT_BASE || '/LegalConnect'}/auth/verify-login-otp.php`,new FormData(otpForm));
    if (result.redirect) window.location.href=result.redirect;
  } catch(error) { showLoginMessage(error.message,true); }
  finally { button.disabled=false; button.textContent='Verify & Continue'; }
});
document.getElementById('loginOtpBack')?.addEventListener('click',()=>{
  otpPanel?.classList.add('hidden'); loginForm?.classList.remove('hidden');
  document.querySelector('#loginModal .role-tabs')?.classList.remove('hidden');
  loginFeedback?.classList.add('hidden');
});

const registerForm = document.getElementById('registerForm');
const registerOtpForm = document.getElementById('registerOtpForm');
const registerOtpPanel = document.getElementById('registerOtpPanel');
const registerRoleTabs = document.getElementById('registerRoleTabs');
const registerFeedback = document.getElementById('registerFeedback');
const showRegisterMessage = (message, error = false) => {
  if (!registerFeedback) return;
  registerFeedback.textContent = message;
  registerFeedback.className = error ? 'alert error' : 'alert';
};
registerForm?.addEventListener('submit', async (event) => {
  event.preventDefault();
  const button = registerForm.querySelector('button[type="submit"]');
  if (button) { button.disabled = true; button.textContent = 'Please wait…'; }
  registerFeedback?.classList.add('hidden');
  try {
    const result = await postForm(registerForm.action, new FormData(registerForm));
    if (result.otp_required) {
      registerForm.classList.add('hidden');
      registerRoleTabs?.classList.add('hidden');
      registerOtpPanel?.classList.remove('hidden');
      document.getElementById('registerOtpMessage').textContent = result.message;
      document.getElementById('registerOtp')?.focus();
    }
  } catch (error) {
    showRegisterMessage(error.message, true);
  } finally {
    if (button) { button.disabled = false; button.textContent = 'Create Account'; }
  }
});
registerOtpForm?.addEventListener('submit', async (event) => {
  event.preventDefault();
  const button = registerOtpForm.querySelector('button[type="submit"]');
  if (button) { button.disabled = true; button.textContent = 'Verifying…'; }
  registerFeedback?.classList.add('hidden');
  try {
    const result = await postForm(`${window.LEGALCONNECT_BASE || '/LegalConnect'}/auth/verify-register-otp.php`, new FormData(registerOtpForm));
    registerOtpPanel?.classList.add('hidden');
    document.getElementById('registerSuccessMessage').textContent = result.message;
    document.getElementById('registerSuccess')?.classList.remove('hidden');
  } catch (error) {
    showRegisterMessage(error.message, true);
  } finally {
    if (button) { button.disabled = false; button.textContent = 'Verify email'; }
  }
});
document.getElementById('registerLoginButton')?.addEventListener('click', () => {
  document.getElementById('registerModal')?.classList.remove('show');
  document.getElementById('loginModal')?.classList.add('show');
});
