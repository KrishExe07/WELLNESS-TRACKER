document.addEventListener("DOMContentLoaded", () => {

  const passwordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*]).{8,}$/;
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  // ---- LOGIN FORM ----
  const loginForm = document.querySelector("form[action='#'][method='post'] h2");
  if (loginForm && loginForm.innerText.includes("Login")) {
    const form = loginForm.closest("form");
    form.addEventListener("submit", (e) => {
      const username = form.querySelector("input[name='username']").value.trim();
      const password = form.querySelector("input[name='password']").value;

      if (username.length < 3) { 
        alert("Username/email must be at least 3 characters!"); 
        e.preventDefault(); 
        return; 
      }
      if (!passwordPattern.test(password)) { 
        alert("Password must be at least 8 characters and include uppercase, lowercase, number, and symbol!"); 
        e.preventDefault(); 
        return; 
      }

      alert("Login form submitted successfully!");
    });
  }

  // ---- SIGNUP FORM ----
  const signupForm = document.querySelector("form[action='#'][method='post'] h2");
  if (signupForm && signupForm.innerText.includes("Sign Up")) {
    const form = signupForm.closest("form");
    form.addEventListener("submit", (e) => {
      const name = form.querySelector("input[name='name']").value.trim();
      const email = form.querySelector("input[name='email']").value.trim();
      const username = form.querySelector("input[name='username']").value.trim();
      const password = form.querySelector("input[name='password']").value;
      const confirm = form.querySelector("input[name='confirm']").value;

      if (name.length < 3) { 
        alert("Name must be at least 3 characters!"); 
        e.preventDefault(); 
        return; 
      }
      if (!emailPattern.test(email)) { 
        alert("Enter a valid email address!"); 
        e.preventDefault(); 
        return; 
      }
      if (username.length < 3) { 
        alert("Username must be at least 3 characters!"); 
        e.preventDefault(); 
        return; 
      }
      if (!passwordPattern.test(password)) { 
        alert("Password must be at least 8 characters and include uppercase, lowercase, number, and symbol!"); 
        e.preventDefault(); 
        return; 
      }
      if (password !== confirm) { 
        alert("Passwords do not match!"); 
        e.preventDefault(); 
        return; 
      }

      alert("Signup form submitted successfully!");
    });
  }

  // ---- ADMIN PANEL ----
  const adminSection = document.querySelector("section h2");
  if (adminSection && adminSection.innerText.includes("Registered Users")) {
    const table = document.querySelector("table");
    table.querySelectorAll("button").forEach(button => {
      button.addEventListener("click", () => {
        const action = button.innerText;
        alert(`Admin ${action} action clicked!`);
      });
    });
  }

  const adminNotesSection = document.querySelector("section h3");
  if (adminNotesSection && adminNotesSection.innerText.includes("Admin Notes")) {
    const postButton = adminNotesSection.parentElement.querySelector("button");
    const textarea = adminNotesSection.parentElement.querySelector("textarea");

    postButton.addEventListener("click", () => {
      if (textarea.value.trim() === "") {
        alert("Please write something before posting!");
        return;
      }
      alert("Announcement posted successfully!");
      textarea.value = "";
    });
  }

  // ---- DIET LOG FORM ----
  const dietForm = document.querySelector("form[action='#'][method='post']");
  if (dietForm && dietForm.querySelector("button") && dietForm.querySelector("h2") && dietForm.querySelector("h2").innerText.includes("Log Your Meals")) {
    dietForm.addEventListener("submit", (e) => {
      e.preventDefault();
      alert("Meal log submitted successfully!");
      dietForm.reset();
    });
  }

  // ---- MINDFULNESS REFLECTION FORM ----
  const mindfulnessForm = document.querySelector("form[action='#'][method='post']");
  if (mindfulnessForm && mindfulnessForm.querySelector("button") && mindfulnessForm.querySelector("button").innerText.includes("Save Reflection")) {
    mindfulnessForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const reflection = mindfulnessForm.querySelector("textarea[name='reflection']").value.trim();
      if (reflection === "") {
        alert("Please write your reflection before submitting!");
        return;
      }
      alert("Reflection saved successfully!");
      mindfulnessForm.reset();
    });
  }

  // ---- MOOD LOG FORM ----
  const moodForm = document.querySelector("form[action='#'][method='post']");
  if (moodForm && moodForm.querySelector("button") && moodForm.querySelector("button").innerText.includes("Submit Mood")) {
    moodForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const selectedMood = moodForm.querySelector("input[name='mood']:checked");
      if (!selectedMood) {
        alert("Please select a mood before submitting!");
        return;
      }
      alert("Mood submitted successfully!");
      moodForm.reset();
    });
  }

  // ---- PROFILE FORM ----
  const profileForm = document.querySelector("form[action='#'][method='post']");
  if (profileForm && profileForm.querySelector("button") && profileForm.querySelector("button").innerText.includes("Update Profile")) {
    profileForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const name = profileForm.querySelector("input[name='name']").value.trim();
      const email = profileForm.querySelector("input[name='email']").value.trim();
      if (name.length < 3) { alert("Name must be at least 3 characters!"); return; }
      if (!emailPattern.test(email)) { alert("Enter a valid email address!"); return; }
      alert("Profile updated successfully!");
    });
  }

  // ---- QUOTES FORM ----
  const quotesForm = document.querySelector("form[action='#'][method='post']");
  if (quotesForm && quotesForm.querySelector("button") && quotesForm.querySelector("button").innerText.includes("Save Quote")) {
    quotesForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const favQuote = quotesForm.querySelector("textarea[name='favquote']").value.trim();
      if (favQuote === "") {
        alert("Please write a quote before saving!");
        return;
      }
      alert("Quote saved successfully!");
      quotesForm.reset();
    });
  }

  // ---- SLEEP TRACKER FORM ----
  const sleepForm = document.querySelector("form[action='#'][method='post']");
  if (sleepForm && sleepForm.querySelector("button") && sleepForm.querySelector("button").innerText.includes("Log Sleep")) {
    sleepForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const bedtime = sleepForm.querySelector("input[name='bedtime']").value;
      const wakeup = sleepForm.querySelector("input[name='wakeup']").value;
      const hours = sleepForm.querySelector("input[name='hours']").value;

      if (!bedtime || !wakeup) {
        alert("Please enter both bedtime and wake-up time!");
        return;
      }
      if (hours <= 0 || hours > 24) {
        alert("Enter valid hours slept (0-24)!");
        return;
      }
      alert("Sleep log submitted successfully!");
      sleepForm.reset();
    });
  }

  // ---- Generic success for any other forms not handled ----
  document.querySelectorAll("form").forEach(form => {
    if (!form.hasAttribute("data-handled")) {
      form.addEventListener("submit", (e) => {
        alert("Form submitted successfully!");
      });
      form.setAttribute("data-handled", "true");
    }
  });

});
