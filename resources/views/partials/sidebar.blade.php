<aside class="sidebar">
  <div class="logo-details">
    <span class="logo-badge">RN</span>
    <span class="logo_name">Rasa Nusantara</span>
  </div>
  <ul class="nav-links">
    <li><a href="#">Dashboard</a></li>
    <li><a href="/menu" class="{{ request()->is('menu*') ? 'active' : '' }}">Menu Kuliner</a></li>
    <li><a href="/kategori" class="{{ request()->is('kategori*') ? 'active' : '' }}">Kategori</a></li>
    <li class="keluar"><a href="#">Keluar (Logout)</a></li>
  </ul>
</aside>
