<style>
.navbar {
  background-color:rgb(255, 240, 190);
  border-bottom: rgb(228, 167, 1) solid 8px;
  box-shadow: 0 4px 2px -2px rgba(0, 0, 0, 0.1);
  position: sticky;
}

@font-face {
  font-family: 'myFont';
  src: url(/css/fonts/MagendaRegular-MVwjx.ttf);
}

.navbar-brand {
  font-family: 'myFont', sans-serif;
  font-size: 30px;
  color: rgb(151, 111, 0);
  font-weight: bold;
  margin-left: 20px;
}

.nav-link {
  font-family: 'myFont', sans-serif;
  font-size: 15px;
  color: rgb(228, 167, 1);
  font-weight: bold;
}
</style>

<nav class="navbar navbar-expand-lg" data-bs-theme="light">
  <div class="container-fluid">
    <a class="navbar-brand" href="/">MELODY</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarColor02" aria-controls="navbarColor02" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-center" id="navbarColor02">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" href="/">Home
            <span class="visually-hidden">(current)</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/about">About Me</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/skills">Skill</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/portfolio">Portfolio</a>
        </li>
      </ul>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
         <a href="/contact_me" class="btn btn-warning">Contact Me</a>
        </li>
      </ul>
    </div>
  </div>
</nav>