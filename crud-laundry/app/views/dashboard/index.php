<?php pesan($error); ?>
    <div class="kartu-stat dasbor">
      <div class="stat pendapatan">
        <span class="ikon-kotak" aria-hidden="true"><span class="ikon" style="--i: var(--i-stat-pendapatan)"></span></span>
        <div>
          <p class="stat-label">Total Pendapatan Bulan Ini</p>
          <p class="stat-nilai"><?= h(rupiah($stat['pendapatan_bulan_ini'] ?? 0)) ?></p>
        </div>
      </div>
      <div class="stat pelanggan">
        <span class="ikon-kotak" aria-hidden="true"><span class="ikon" style="--i: var(--i-stat-pelanggan)"></span></span>
        <div>
          <p class="stat-label">Total Pelanggan Terdaftar</p>
          <p class="stat-nilai"><?= (int) ($stat['total_pelanggan'] ?? 0) ?></p>
        </div>
      </div>
      <div class="stat belum">
        <span class="ikon-kotak" aria-hidden="true"><span class="ikon" style="--i: var(--i-stat-belum)"></span></span>
        <div>
          <p class="stat-label">Total Laundry Belum Selesai</p>
          <p class="stat-nilai"><?= (int) ($stat['belum_selesai'] ?? 0) ?></p>
        </div>
      </div>
      <div class="stat transaksi">
        <span class="ikon-kotak" aria-hidden="true"><span class="ikon" style="--i: var(--i-stat-transaksi)"></span></span>
        <div>
          <p class="stat-label">Total Transaksi Masuk Hari Ini</p>
          <p class="stat-nilai"><?= (int) ($stat['masuk_hari_ini'] ?? 0) ?></p>
        </div>
      </div>
    </div>
