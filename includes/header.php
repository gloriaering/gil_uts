<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kebudayaan Sulut</title>
  <style>
  /* Navbar */
  header {
    background: rgba(0,0,0,0.7);
    backdrop-filter: blur(6px);
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 1000;
  }
  nav {
    max-width: 1100px;
    margin: auto;
    padding: 12px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .logo {
    font-size: 1.5rem;
    font-weight: bold;
    color: #ffcc00;
    text-transform: uppercase;
    letter-spacing: 2px;
  }
  .nav-links {
    display: flex;
    gap: 25px;
  }
  .nav-links a {
    color: #fff;
    text-decoration: none;
    font-weight: 500;
    position: relative;
    transition: color .3s;
  }
  .nav-links a::after {
    content: "";
    width: 0%;
    height: 2px;
    position: absolute;
    left: 0; bottom: -5px;
    background: #ffcc00;
    transition: width .3s;
  }
  .nav-links a:hover {
    color: #ffcc00;
  }
  .nav-links a:hover::after {
    width: 100%;
  }

  /* Burger Menu (mobile) */
  .burger {
    display: none;
    flex-direction: column;
    cursor: pointer;
  }
  .burger span {
    height: 3px;
    width: 25px;
    background: #fff;
    margin: 4px 0;
    transition: 0.4s;
  }
  @media(max-width:768px){
    .nav-links {
      position: absolute;
      top: 60px;
      left: -100%;
      flex-direction: column;
      background: rgba(0,0,0,0.9);
      width: 100%;
      padding: 20px;
      gap: 15px;
      text-align: center;
      transition: left .3s;
    }
    .nav-links.active {
      left: 0;
    }
    .burger { display: flex; }
  }
  </style>
  <script>
  function toggleMenu(){
    document.querySelector('.nav-links').classList.toggle('active');
  }
  </script>
</head>
<body>
<header>
  <nav>
    <div class="logo">Sulut Culture</div>
    <div class="nav-links">
    </div>
    <div class="burger" onclick="toggleMenu()">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </nav>
</header>
