<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title></title>
  @yield('css.form')
  @yield('css.dashboard')
  @yield('css.tableresep')
  <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('style/dashboard.css') }}">
</head>
<body>

  <div class="dashboard-container">
    <aside class="sidebar">
      <h2 class="brand">CHEFER</h2>
      <nav>
        <ul>
          <li><a href="#">Dashboard</a></li>
          <li><a href="#">Users</a></li>
          <li><a  href="{{ route('reseps.index') }}" class="active">Recipes</a></li>
          <li><a href="#">Settings</a></li>
        </ul>
      </nav>
    </aside>

      <section class="content-area">
        @yield('resep')
         
      </section>
    </main>
  </div>

</body>
</html>
