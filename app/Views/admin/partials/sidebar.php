<?php
$menu = $menu ?? [];
$currentPage = $currentPage ?? '';
?>

<div>
    <!-- Logo dan Nama LPM -->
    <div class="d-flex align-items-center gap-3 px-2 mb-4">
        <div class="brand-mark">
            <i class="fas fa-shield-halved"></i>
        </div>

        <div>
            <div class="fw-bold text-white lh-sm">
                LPM STBA JIA
            </div>
            <small style="color:var(--side-sub);">
                Panel Administrator
            </small>
        </div>
    </div>

    <!-- Menu Sidebar -->
    <nav>
        <?php foreach ($menu as [$url, $ikon, $teks]) : ?>
            <?php
            $menuPage = basename($url);
            $active = ($menuPage === $currentPage);
            ?>

            <a href="<?= base_url($url); ?>"
               class="nav-link-x <?= $active ? 'active' : ''; ?>">

                <i class="fas <?= $ikon; ?>"></i>
                <span><?= esc($teks); ?></span>

            </a>
        <?php endforeach; ?>
    </nav>
</div>

<!-- Tombol Logout -->
<div class="pt-3 mt-3"
     style="border-top:1px solid rgba(255,255,255,.14);">

    <a href="<?= base_url('logout'); ?>"
       class="nav-link-x logout">

        <i class="fas fa-right-from-bracket"></i>
        <span>Logout</span>

    </a>
</div>
