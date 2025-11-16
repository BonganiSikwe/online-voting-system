<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Online Voting System</title>
<style>
  :root{--primary:#000080;--primary-dark:#005ea2;--bg:#f4f4f4}
  body{font-family:Arial,Helvetica,sans-serif;margin:0;background:var(--bg);color:#222}
  header{background:var(--primary);color:white;padding:18px 12px;text-align:center}
  nav{display:flex;justify-content:center;background:var(--primary-dark);gap:6px;flex-wrap:wrap}
  nav a{color:white;text-decoration:none;padding:12px 16px;display:inline-block;cursor:pointer}
  nav a:hover{background:#003f7d}
  main{max-width:1000px;margin:24px auto;padding:20px;background:#fff;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.08)}
  footer{background:var(--primary);color:#fff;text-align:center;padding:12px;margin-top:16px}
  .section{display:none}
  .active{display:block}
  input,select{width:100%;padding:8px;margin:6px 0 14px 0;border:1px solid #ccc;border-radius:4px;box-sizing:border-box}
  button,.btn{background:var(--primary);color:white;padding:10px 14px;border:0;border-radius:6px;cursor:pointer;font-weight:600}
  button:hover,.btn:hover{background:var(--primary-dark)}
  .row{display:flex;gap:12px}
  .col{flex:1}
  .small{font-size:0.9em;color:#555}
  table{width:100%;border-collapse:collapse;margin-top:12px}
  th,td{padding:10px;border:1px solid #e6e6e6;text-align:left}
  .center{text-align:center}
  .success{background:#e6ffed;border:1px solid #b7f0c7;padding:12px;border-radius:6px;color:#0b5b2d}
  .error{background:#ffe6e6;border:1px solid #f0b7b7;padding:12px;border-radius:6px;color:#5b0b0b}
  .muted{color:#666;font-size:0.95em}
  .actions{display:flex;gap:8px;flex-wrap:wrap}
  @media(max-width:640px){.row{flex-direction:column}nav{padding:6px}}
</style>
</head>
<body>

<header>
  <header style="display:flex; align-items:left; justify-content:center; gap:12px; background:#FFC107; color:#FFD700; padding:18px 12px;">
  <img src="images/parties/IEC.png" alt="IEC Logo" height="40">
  </header>
  <h1>South African Online Voting System</h1>
</header>

<nav class="no-print">
  <a data-target="home">HOME</a>
  <a data-target="register">REGISTER</a>
  <a data-target="login">VOTER LOGIN</a>
  <a data-target="adminLogin">ADMIN LOGIN</a>
  <a data-target="analytics">ANALYTICS</a>
</nav>

<main>
  <!-- HOME -->
  <section id="home" class="section active">
    <h2>Welcome</h2>
    <p>Use the menu to register, login as voter, or login as administrator.</p>
    <p>Download the User Manual to learn how to register, vote, and navigate the online voting system safely and efficiently.</p>
    <div style="text-align:left; margin-top:20px;">
      <a href="E-Voting User Guide.pdf" download>
        <button style="background:#FFD700; color:#000; padding:12px 20px; border:none; border-radius:6px; font-weight:600;">📄 Download User Manual</button>
      </a>
    </div>
    <div class="row">
      <div class="col">
        <h3>Quick actions</h3>
        <div class="actions">
          <button data-show="register" style="background:#FFD700; color:#000;">Register (Voter)</button>
          <button data-show="login" style="background:#FFD700; color:#000;">Voter Login</button>
          <button data-show="adminLogin" style="background:#FFD700; color:#000;">Admin Login</button>
        </div>
      </div>
      <div class="col">
        <h3>Notes:</h3>
        <ul class="muted">
          <li>Registration allowed for valid South African National ID holders</li>
          <li>Voters can only vote once</li>
          <li>POPIA: Vote listing shows receipt & time but never displays the candidate's ID.</li>
          <li>For full POPIA details, visit <a href="https://www.justice.gov.za/legislation/acts/2013-004.pdf" target="_blank">the official government document</a></li>
          <li>Contact support at queries@saevote.co.za or 012 846 2547</li>
        </ul>
      </div>
    </div>
  </section>

    <!-- VOTER REGISTRATION -->
    <section id="register" class="section">
      <h2>Voter Registration</h2>
      <div id="regMsg"></div>
      <form id="regForm">
        <label for="regID">National ID (13 digits)</label>
        <input id="regID" type="text" maxlength="13" placeholder="Enter your 13-digit ID" required />

        <label for="regName">First Name</label>
        <input id="regName" type="text" placeholder="Enter your first name" required />

        <label for="regSurname">Last Name</label>
        <input id="regSurname" type="text" placeholder="Enter your last name" required />

        <label for="regPass">Create Password</label>
        <input id="regPass" type="password" placeholder="Create a secure password" required />

        <button type="submit">Register</button>
      </form>
    </section>

  
    <!-- VOTER LOGIN -->
    <section id="login" class="section">
      <h2>Voter Login</h2>
      <div id="loginMsg"></div>
      <form id="loginForm">
        <label for="loginID">National ID</label>
        <input id="loginID" type="text" maxlength="13" placeholder="Enter your 13-digit ID" required />

        <label for="loginPass">Password</label>
        <input id="loginPass" type="password" placeholder="Enter your password" required />

        <button type="submit">Login</button>

        <button type="button" id="resetBtn" style="margin-top:10px; background:#060270; color:#FFF; padding:10px 14px; border:none; border-radius:6px; cursor:pointer; font-weight:600;">
          Reset Password
        </button>
      </form>
    </section>

    <!-- VOTER DASHBOARD -->
    <section id="voterDash" class="section">
      <h2>Voting Dashboard</h2>
      <p id="voterWelcome" class="small"></p>
      <div id="voteMsg"></div>

      <form id="voteForm">
        <label for="localSelect">Local Election</label>
        <select id="localSelect" required>
          <option value="">-- select party --</option>
        </select>

        <label for="provSelect">Provincial Election</label>
        <select id="provSelect" required>
          <option value="">-- select party --</option>
        </select>

        <label for="natSelect">National Election</label>
        <select id="natSelect" required>
          <option value="">-- select party --</option>
        </select>

        <button type="submit">Submit Vote</button>
      </form>

      <div id="postVote" style="margin-top:12px;"></div>

      <div style="margin-top:10px;">
        <button id="logoutBtn">Logout</button>
        <button data-show="home">Home</button>
      </div>
    </section>

    <!-- ADMIN LOGIN -->
    <section id="adminLogin" class="section">
      <h2>Administrator Login</h2>
      <div id="adminMsg"></div>
      <form id="adminForm">
        <label for="adminID">Admin ID</label>
        <input id="adminID" name="admin_id" type="text" maxlength="13" placeholder="Enter your 13-digit ID" required />

        <label for="adminWork">Work Number</label>
        <input id="adminWork" name="work_number" type="text" placeholder="Enter your work number" required />

        <label for="adminPosition">Position</label>
        <select id="adminPosition" name="position" required>
          <option value="">-- select position --</option>
          <option value="Election Officer">Election Officer</option>
          <option value="Supervisor">Supervisor</option>
          <option value="IT Admin">IT Admin</option>
        </select>

        <button type="submit">Login as Admin</button>
      </form>
    </section>

    <!-- ADMIN DASHBOARD -->
    <section id="adminDash" class="section">
      <h2>Admin Dashboard</h2>
      <p id="adminWelcome" class="small"></p>
      <div id="adminStats"></div>

      <div style="margin-top:10px;">
        <button id="refreshAdmin" class="btn">Refresh Stats</button>
        <button id="adminLogoutBtn" class="btn">Logout</button>
      </div>

      <canvas id="localChart" height="45"></canvas>
      <canvas id="provChart" height="45"></canvas>
      <canvas id="natChart" height="45"></canvas>
    </section>

    <!-- ANALYTICS -->
    <section id="analytics" class="section">
      <h2>Analytics & Votes</h2>

      <div style="margin-top:10px;">
        <button id="refreshAnalytics" class="btn">Refresh Analytics</button>
      </div>

      <div id="analyticsTable" style="margin-top:20px;"></div>

      <canvas id="localChart2" height="45"></canvas>
      <canvas id="provChart2" height="45"></canvas>
      <canvas id="natChart2" height="45"></canvas>
    </section>
    
</main>

<footer>&copy; 2025 Online Voting System.</footer>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {

  // Navigation links
  document.querySelectorAll("nav a, button[data-show]").forEach(el => {
    el.addEventListener("click", () => {
      const target = el.dataset.target || el.dataset.show;
      show(target);
    });
  });

  // Show function
  function show(id){
    document.querySelectorAll(".section").forEach(sec => sec.classList.remove("active"));
    document.getElementById(id).classList.add("active");
  }

  // Messages
  function showMessage(id, text, type="success"){
    const el = document.getElementById(id);
    el.innerHTML = `<div class="${type}">${text}</div>`;
    setTimeout(() => el.innerHTML = "", 5000);
  }

  // Party list
  const parties = [
    {id:'ANC', name:'African National Congress (ANC)'},
    {id:'DA', name:'Democratic Alliance (DA)'},
    {id:'EFF', name:'Economic Freedom Fighters (EFF)'},
    {id:'IFP', name:'Inkatha Freedom Party (IFP)'},
    {id:'COPE', name:'Congress of the People (COPE)'},
    {id:'ACDP', name:'African Christian Democratic Party (ACDP)'},
    {id:'UDM', name:'United Democratic Movement (UDM)'},
    {id:'ALJAMA', name:'Al Jama-ah'},
    {id:'ATM', name:'African Transformation Movement (ATM)'},
    {id:'GOOD', name:'GOOD Party'},
    {id:'PA', name:'Patriotic Alliance (PA)'},
    {id:'BOSA', name:'Build One South Africa (BOSA)'},
    {id:'MK', name:'uMkhonto weSizwe Party (MK)'},
    {id:'ACTIONSA', name:'ActionSA'},
    {id:'FF+', name:'Freedom Front Plus (FF+)'}
  ];

  // Populate dropdowns
  function populatePartySelects(){
    ["localSelect", "provSelect", "natSelect"].forEach(sel => {
      const box = document.getElementById(sel);
      box.innerHTML = "<option value=''>-- select party --</option>";
      parties.forEach(p => {
        box.innerHTML += `<option value="${p.id}">${p.name}</option>`;
      });
    });
  }

}); 

    // Registration
    document.getElementById("regForm").addEventListener("submit", async e => {
      e.preventDefault();

      const id = document.getElementById("regID").value.trim();
      const first = document.getElementById("regName").value.trim();
      const last = document.getElementById("regSurname").value.trim();
      const pass = document.getElementById("regPass").value.trim();

      if (!/^\d{13}$/.test(id)) {
        return showMessage("regMsg", "❌ Enter valid 13-digit ID", "error");
      }
      if (!first || !last || !pass) {
        return showMessage("regMsg", "❌ All fields are required", "error");
      }
      if (pass.length < 6) {
        return showMessage("regMsg", "❌ Password must be at least 6 characters", "error");
      }

      const fd = new FormData();
      fd.append("national_id", id);
      fd.append("first_name", first);
      fd.append("last_name", last);
      fd.append("password", pass);

      try {
        const res = await fetch("register.php", { method: "POST", body: fd });
        const txt = await res.text();

        if (txt.toLowerCase().includes("success")) {
          showMessage("regMsg", "✅ Registration successful!", "success");
          setTimeout(() => show("login"), 1500);
        } else {
          showMessage("regMsg", txt, "error");
        }
      } catch {
        showMessage("regMsg", "❌ Server error", "error");
      }
    });

  // Voter Login
  document.getElementById("loginForm").addEventListener("submit", async e => {
    e.preventDefault();

    const id = document.getElementById("loginID").value.trim();
    const pass = document.getElementById("loginPass").value.trim();

    if (!/^\d{13}$/.test(id)) return showMessage("loginMsg", "❌ Invalid ID format", "error");
    if (!pass) return showMessage("loginMsg", "❌ Password is required", "error");

    const fd = new FormData();
    fd.append("action", "login");
    fd.append("national_id", id);
    fd.append("password", pass);

    try {
      const res = await fetch("voter_auth.php", { method: "POST", body: fd });
      const data = await res.json();

      if (!data.success) return showMessage("loginMsg", data.message, "error");

      sessionStorage.setItem("voter_id", id);
      document.getElementById("voterWelcome").textContent = `Welcome, ${data.first_name}`;
      populatePartySelects();
      show("voterDash");
    } catch {
      showMessage("loginMsg", "❌ Server error", "error");
    }
  });

  // Password Reset
  document.getElementById("resetBtn").addEventListener("click", async () => {
    const id = prompt("Enter your 13-digit ID:")?.trim();
    if (!/^\d{13}$/.test(id)) return alert("❌ Invalid ID format");

    const first = prompt("Enter your first name:")?.trim();
    const last = prompt("Enter your last name:")?.trim();
    if (!first || !last) return alert("❌ First and last name are required");

    const newPass = prompt("Enter your new password (min 6 chars):")?.trim();
    if (!newPass || newPass.length < 6) return alert("❌ Password too short");

    const fd = new FormData();
    fd.append("action", "reset");
    fd.append("national_id", id);
    fd.append("first_name", first);
    fd.append("last_name", last);
    fd.append("new_password", newPass);

    try {
      const res = await fetch("voter_auth.php", { method: "POST", body: fd });
      const data = await res.json();
      alert(data.message);
    } catch {
      alert("❌ Network or server error");
    }
  });

  // Voting Form
  document.getElementById("voteForm").addEventListener("submit", async e => {
    e.preventDefault();
    const voter = sessionStorage.getItem("voter_id");
    if (!voter) return show("login");

    const fd = new FormData();
    fd.append("voter_id", voter);
    fd.append("local", document.getElementById("localSelect").value);
    fd.append("provincial", document.getElementById("provSelect").value);
    fd.append("national", document.getElementById("natSelect").value);

    try {
      const res = await fetch("vote.php", { method: "POST", body: fd });
      const html = await res.text();
      document.getElementById("voteForm").style.display = "none";
      document.getElementById("postVote").innerHTML = html;
      document.getElementById("voteForm").reset(); // optional: clear selections
    } catch {
      showMessage("voteMsg", "❌ Error submitting vote", "error");
    }
  });

  // Logout
  document.getElementById("logoutBtn").addEventListener("click", () => {
    sessionStorage.removeItem("voter_id");
    show("login");
  });

});
</script>
</body>
</html>
