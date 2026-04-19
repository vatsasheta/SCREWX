<?php
require_once 'includes/auth.php';
$user = get_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ScrewX — Classic Games</title>
  <link rel="stylesheet" href="css/style.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>

<nav class="navbar">
  <a href="index.php" class="logo">
    <span class="logo-box">SX</span>
    <span class="logo-text">ScrewX</span>
  </a>
  <ul class="nav-links">
    <li><a href="#games">Games</a></li>
    <li><a href="#about">About</a></li>
    <?php if ($user): ?>
      <li><a href="dashboard.php" class="btn-outline">Dashboard</a></li>
      <li><span class="nav-user">Hi, <?= htmlspecialchars($user['username']) ?></span></li>
      <li><a href="logout.php" class="btn-white">Log Out</a></li>
    <?php else: ?>
      <li><a href="login.php" class="btn-outline">Log In</a></li>
      <li><a href="register.php" class="btn-white">Sign Up</a></li>
    <?php endif; ?>
  </ul>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-badge"><span class="dot"></span> 9 classic games · free forever</div>
  <h1 class="hero-title">ScrewX</h1>
  <p class="hero-sub">Discover timeless games crafted for the modern player.<br>Clean, simple, endlessly entertaining.</p>
  <a href="#games" class="btn-primary">Explore Games</a>
</section>

<!-- GAMES -->
<section class="games-section" id="games">
  <p class="section-label">GAME LIBRARY</p>
  <h2 class="section-title">Choose Your Game</h2>
  <p class="section-desc">9 classic games with a clean modern look. No downloads, no ads — just play.</p>

  <div class="games-grid">

    <a href="games/tictactoe.html" class="game-card">
      <div class="game-logo">❌</div>
      <div class="card-body">
        <h3>Tic-Tac-Toe</h3>
        <p>Classic X's and O's. Battle a friend or play solo against AI with minimax logic.</p>
      </div>
      <div class="card-footer">
        <span class="card-tag">MULTIPLAYER</span>
        <span class="card-arrow">→</span>
      </div>
    </a>

    <a href="games/snake.html" class="game-card">
      <div class="game-logo">🐍</div>
      <div class="card-body">
        <h3>Snake</h3>
        <p>Eat, grow, survive. The timeless classic that never gets old.</p>
      </div>
      <div class="card-footer">
        <span class="card-tag">CLASSIC</span>
        <span class="card-arrow">→</span>
      </div>
    </a>

    <a href="games/memory.html" class="game-card">
      <div class="game-logo">🧠</div>
      <div class="card-body">
        <h3>Memory Match</h3>
        <p>Flip cards and match pairs. Train your memory and beat your move count.</p>
      </div>
      <div class="card-footer">
        <span class="card-tag">PUZZLE</span>
        <span class="card-arrow">→</span>
      </div>
    </a>

    <a href="games/2048.html" class="game-card">
      <div class="game-logo">🔢</div>
      <div class="card-body">
        <h3>2048</h3>
        <p>Merge tiles and chase the big number. Easy to learn, impossibly hard to master.</p>
      </div>
      <div class="card-footer">
        <span class="card-tag">PUZZLE</span>
        <span class="card-arrow">→</span>
      </div>
    </a>

    <a href="games/minesweeper.html" class="game-card">
      <div class="game-logo">💣</div>
      <div class="card-body">
        <h3>Minesweeper</h3>
        <p>Logic under pressure. One wrong click and it's all over. 3 difficulties.</p>
      </div>
      <div class="card-footer">
        <span class="card-tag">STRATEGY</span>
        <span class="card-arrow">→</span>
      </div>
    </a>

    <a href="games/breakout.html" class="game-card">
      <div class="game-logo">🏓</div>
      <div class="card-body">
        <h3>Breakout</h3>
        <p>Smash every brick with a bouncing ball. Don't let it drop — 3 lives only.</p>
      </div>
      <div class="card-footer">
        <span class="card-tag">ARCADE</span>
        <span class="card-arrow">→</span>
      </div>
    </a>

    <a href="games/flappy.html" class="game-card">
      <div class="game-logo">🐦</div>
      <div class="card-body">
        <h3>Flappy Bird</h3>
        <p>Tap to flap, dodge the pipes. One of the hardest games ever made.</p>
      </div>
      <div class="card-footer">
        <span class="card-tag">ARCADE</span>
        <span class="card-arrow">→</span>
      </div>
    </a>

    <a href="games/wordle.html" class="game-card">
      <div class="game-logo">📝</div>
      <div class="card-body">
        <h3>Wordle</h3>
        <p>Guess the 5-letter word in 6 tries. Green = right, yellow = wrong spot.</p>
      </div>
      <div class="card-footer">
        <span class="card-tag">WORD</span>
        <span class="card-arrow">→</span>
      </div>
    </a>

    <a href="games/sudoku.html" class="game-card">
      <div class="game-logo">🔷</div>
      <div class="card-body">
        <h3>Sudoku</h3>
        <p>Fill the 9×9 grid using logic alone. Easy, medium, and hard presets.</p>
      </div>
      <div class="card-footer">
        <span class="card-tag">LOGIC</span>
        <span class="card-arrow">→</span>
      </div>
    </a>

  </div>
</section>

<!-- ABOUT -->
<section class="about-section" id="about">
  <div class="about-inner">
    <div class="about-text">
      <p class="section-label">ABOUT SCREWX</p>
      <h2>Built for the love of games</h2>
      <p>ScrewX is a collection of classic games built with a clean, minimal design. No ads, no sign-in required to play, no nonsense. Create an account to track your progress.</p>
      <?php if (!$user): ?>
        <br>
        <a href="register.php" class="btn-primary" style="padding:13px 36px;font-size:14px">Create Free Account</a>
      <?php else: ?>
        <br>
        <a href="dashboard.php" class="btn-primary" style="padding:13px 36px;font-size:14px">Go to Dashboard</a>
      <?php endif; ?>
    </div>
    <div class="stats-grid">
      <div class="stat-box"><div class="stat-num">9</div><div class="stat-lbl">Games available</div></div>
      <div class="stat-box"><div class="stat-num">0</div><div class="stat-lbl">Ads or trackers</div></div>
      <div class="stat-box"><div class="stat-num">∞</div><div class="stat-lbl">Replays</div></div>
      <div class="stat-box"><div class="stat-num">Free</div><div class="stat-lbl">Always</div></div>
    </div>
  </div>
</section>

<footer>
  <div class="logo">
    <span class="logo-box">SX</span>
    <span class="logo-text">ScrewX</span>
  </div>
  <p>&copy; 2025 ScrewX — Classic games, reimagined.</p>
</footer>

<script>
  document.querySelectorAll('a[href^="#"]').forEach(function(a){
    a.addEventListener('click',function(e){
      var t=document.querySelector(a.getAttribute('href'));
      if(t){e.preventDefault();t.scrollIntoView({behavior:'smooth'});}
    });
  });
</script>

</body>
</html>
