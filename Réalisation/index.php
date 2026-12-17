<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard | Study Planner</title>
  <link rel="stylesheet" href="css/style (2).css">
</head>
<body>

  <header class="site-header">
    <div class="container header-inner">
      <a href="index.html" class="logo"><span class="logo-star">✦</span> Study Planner</a>
      <nav class="nav">
        <a href="index.html" class="active">Dashboard</a>
        <a href="tasks.html">Tasks</a>
        <a href="calendar.html">Calendar</a>
        <a href="notes.html">Notes</a>
        <a href="settings.html">Settings</a>
      </nav>
    </div>
  </header>

  <main class="container">

    <section class="page-title">
      <p class="eyebrow">Your study space</p>
      <h1>Dashboard</h1>
    </section>

    <!-- HERO -->
    <section class="hero">
      <div class="hero-text">
        <p class="eyebrow light">A little progress every day</p>
        <h2>Make space for your best ideas.</h2>
        <p class="hero-sub">Plan your study time, keep your tasks in order, and celebrate every small win.</p>
        <a href="tasks.html" class="btn">Explore my tasks →</a>
      </div>
      <div class="hero-image">
        <!-- Mets ton image dans images/study.jpg -->
        <img src="images/study.jpg" alt="Hand writing in a notebook next to a cup">
        <span class="badge">Study • Focus • Grow</span>
      </div>
    </section>

    <!-- STATS -->
    <section class="stats">
      <article class="stat stat-blue">
        <span class="stat-icon">☰</span>
        <p class="stat-label">Total tasks</p>
        <p class="stat-value">4</p>
      </article>
      <article class="stat stat-orange">
        <span class="stat-icon">✓</span>
        <p class="stat-label">Completed tasks</p>
        <p class="stat-value">1</p>
      </article>
      <article class="stat stat-purple">
        <span class="stat-icon">◔</span>
        <p class="stat-label">Upcoming tasks</p>
        <p class="stat-value">2</p>
      </article>
    </section>

    <!-- PROGRESS -->
    <section class="card progress-card">
      <div class="progress-head">
        <div>
          <p class="eyebrow">Keep going</p>
          <h2>Your progress</h2>
        </div>
        <span class="progress-percent">25%</span>
      </div>
      <div class="progress-bar"><div class="progress-fill" style="width:25%"></div></div>
      <p class="muted">1 out of 4 tasks completed.</p>
    </section>

    <!-- RECENT TASKS -->
   <section class="card tasks-card">

    <div class="tasks-head">
        <h2>Recent tasks</h2>
        <a href="tasks.html" class="see-all">See all →</a>
    </div>

    <ul class="task-list">

        <?php foreach ($tasks as $task):?>

            <li class="task">

                <div>
                    <h3><?=htmlspecialchars($task["title"])?></h3>

                    <p class="muted">
                        <?=htmlspecialchars($task["category"]) ?>
                        · Due <?=htmlspecialchars($task["date"])?>
                    </p>
                </div>

                <span class="status <?=htmlspecialchars( $task["class"])?>">
                    <?=htmlspecialchars( $task["status"]) ?>
                </span>

            </li>

      <?php endforeach;?>

    </ul>

    </section>

  </main>

  <footer class="site-footer">
    <div class="container">© 2026 Study Planner</div>
  </footer>

</body>
</html>
