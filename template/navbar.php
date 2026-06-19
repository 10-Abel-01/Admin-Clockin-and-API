<?php
require_once "component/auth-check.php";
$current = basename($_SERVER['PHP_SELF']);
$navItems = [
  ['href' => 'dashboard.php',   'label' => 'Dashboard',     'icon' => '📊'],
  ['href' => 'user.php',        'label' => 'Karyawan',      'icon' => '👥'],
  ['href' => 'jabatan.php',     'label' => 'Jabatan',       'icon' => '🏷️'],
  ['href' => 'absen.php',       'label' => 'Absensi',       'icon' => '📋'],
  ['href' => 'rekap-absen.php', 'label' => 'Rekap Absensi', 'icon' => '📈'],
  ['href' => 'shift.php',       'label' => 'Shift',         'icon' => '🕐'],
  ['href' => 'cuti.php',        'label' => 'Kuota Cuti',    'icon' => '📅'],
  ['href' => 'izin.php',        'label' => 'Izin',          'icon' => '📝'],
  ['href' => 'lembur.php',      'label' => 'Lembur',        'icon' => '⏱️'],
];
?>

<style>
  *,
  *::before,
  *::after {
    box-sizing: border-box;
  }

  body {
    margin: 0;
    font-family: 'Segoe UI', system-ui, sans-serif;
    background: #f0f4f8;
    transition: padding-left 0.25s ease;
  }

  .ck-topbar {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 60px;
    z-index: 300;
    background: #fff;
    border-bottom: 1px solid #e2e8f0;
    box-shadow: 0 1px 6px rgba(0, 0, 0, 0.06);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 1.25rem;
  }

  .ck-topbar-left {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .ck-toggle {
    background: none;
    border: none;
    cursor: pointer;
    padding: 7px 9px;
    border-radius: 8px;
    color: #475569;
    font-size: 1.2rem;
    line-height: 1;
    transition: background 0.15s;
  }

  .ck-toggle:hover {
    background: #f1f5f9;
  }

  .ck-brand {
    display: flex;
    align-items: center;
    gap: 9px;
    text-decoration: none;
  }

  .ck-brand-icon {
    width: 34px;
    height: 34px;
    background: linear-gradient(135deg, #0ea5e9, #0284c7);
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    box-shadow: 0 2px 6px rgba(14, 165, 233, 0.3);
  }

  .ck-brand-name {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    letter-spacing: -.02em;
  }

  .ck-brand-sub {
    font-size: .62rem;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: .06em;
  }

  .ck-topbar-right {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .ck-greeting {
    font-size: .82rem;
    color: #64748b;
  }

  .ck-logout {
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 6px 14px;
    background: #fee2e2;
    color: #dc2626;
    border: none;
    border-radius: 8px;
    font-size: .8rem;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: background 0.2s;
  }

  .ck-logout:hover {
    background: #fecaca;
    color: #b91c1c;
  }

  /* ── SIDEBAR ── */
  .ck-sidebar {
    position: fixed;
    top: 60px;
    left: 0;
    bottom: 0;
    width: 210px;
    background: #fff;
    border-right: 1px solid #e2e8f0;
    padding: .75rem .6rem;
    overflow-y: auto;
    overflow-x: hidden;
    z-index: 200;
    transition: transform 0.25s ease, width 0.25s ease;
  }

  /* State: sidebar tersembunyi */
  body.sidebar-closed .ck-sidebar {
    transform: translateX(-210px);
  }

  body.sidebar-closed .ck-content {
    margin-left: 0 !important;
  }

  .ck-sidebar-label {
    font-size: .62rem;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: #94a3b8;
    padding: 0 .5rem;
    margin: .25rem 0 .4rem;
    white-space: nowrap;
  }

  .ck-sidebar a {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 8px 10px;
    border-radius: 8px;
    text-decoration: none;
    font-size: .83rem;
    font-weight: 500;
    color: #475569;
    transition: all 0.15s;
    margin-bottom: 2px;
    white-space: nowrap;
  }

  .ck-sidebar a .ni {
    width: 26px;
    height: 26px;
    border-radius: 7px;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    flex-shrink: 0;
    transition: background 0.15s;
  }

  .ck-sidebar a:hover {
    background: #f8fafc;
    color: #0f172a;
  }

  .ck-sidebar a:hover .ni {
    background: #e0f2fe;
  }

  .ck-sidebar a.active {
    background: #eff6ff;
    color: #0284c7;
    font-weight: 600;
  }

  .ck-sidebar a.active .ni {
    background: linear-gradient(135deg, #0ea5e9, #0284c7);
    box-shadow: 0 2px 5px rgba(14, 165, 233, 0.3);
  }

  /* ── CONTENT ── */
  .ck-content {
    margin-top: 60px;
    margin-left: 210px;
    padding: 2rem;
    min-height: calc(100vh - 60px);
    transition: margin-left 0.25s ease;
    /* tidak perlu flex */
  }

  /* Overlay mobile */
  .ck-overlay {
    display: none;
    position: fixed;
    inset: 60px 0 0 0;
    background: rgba(0, 0, 0, 0.2);
    z-index: 199;
  }

  @media (max-width: 768px) {
    .ck-sidebar {
      transform: translateX(-210px);
    }

    body.sidebar-open .ck-sidebar {
      transform: translateX(0);
    }

    body.sidebar-open .ck-overlay {
      display: block;
    }

    .ck-content {
      margin-left: 0 !important;
      padding: 1rem;
    }

    .ck-greeting {
      display: none;
    }
  }
</style>

<div class="ck-topbar">
  <div class="ck-topbar-left">
    <button class="ck-toggle" id="ck-toggle-btn" onclick="toggleSidebar()" title="Toggle menu">☰</button>
    <a href="dashboard.php" class="ck-brand">
      <div class="ck-brand-icon">⏱️</div>
      <div>
        <div class="ck-brand-name">Clockin</div>
        <div class="ck-brand-sub">Admin Panel</div>
      </div>
    </a>
  </div>
  <div class="ck-topbar-right">
    <span class="ck-greeting">Halo, <strong>Admin</strong></span>
    <a href="component/logout.php" class="ck-logout">⬅ Keluar</a>
  </div>
</div>

<aside class="ck-sidebar" id="ck-sidebar">
  <div class="ck-sidebar-label">Menu Utama</div>
  <?php foreach ($navItems as $item): ?>
    <a href="<?= $item['href'] ?>" class="<?= ($current === $item['href']) ? 'active' : '' ?>">
      <span class="ni"><?= $item['icon'] ?></span>
      <?= $item['label'] ?>
    </a>
  <?php endforeach; ?>
</aside>

<div class="ck-overlay" id="ck-overlay" onclick="toggleSidebar()"></div>

<script>
  const SIDEBAR_KEY = 'ck_sidebar_open';

  function toggleSidebar() {
    const isDesktop = window.innerWidth > 768;
    if (isDesktop) {
      const closed = document.body.classList.toggle('sidebar-closed');
      localStorage.setItem(SIDEBAR_KEY, closed ? '0' : '1');
    } else {
      document.body.classList.toggle('sidebar-open');
    }
  }

  (function() {
    if (window.innerWidth > 768) {
      const saved = localStorage.getItem('ck_sidebar_open');
      if (saved === '0') {
        document.body.classList.add('sidebar-closed');
      }
    }
  })();
</script>