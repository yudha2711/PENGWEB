<?php
// Ambil semua data resep dari database dan gabungkan dengan nama pembuatnya
$query = "
    SELECT 
        resep.judul, 
        resep.deskripsi, 
        users.username AS pembuat
    FROM resep
    JOIN users ON resep.user_id = users.id
    ORDER BY resep.id DESC
";

$result = mysqli_query($conn, $query);
$semua_resep = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<div class="content-section">
    <h2> Kumpulan Resep</h2>
    <p>Jelajahi semua resep lezat yang dibagikan oleh komunitas kami. Selamat mencoba!</p>
    
    <div class="recipes-grid">
        <?php if(count($semua_resep) > 0): ?>
            <?php foreach($semua_resep as $resep): ?>
                <div class="recipe-card">
                    <img src="https://source.unsplash.com/400x300/?food,<?php echo urlencode($resep['judul']); ?>" alt="<?php echo htmlspecialchars($resep['judul']); ?>">
                    <div class="recipe-card-content">
                        <h3><?php echo htmlspecialchars($resep['judul']); ?></h3>
                        <p style="font-size: 0.9em; color: var(--text-light); margin-bottom: 0.5rem;">
                            Dibuat oleh: <strong><?php echo htmlspecialchars($resep['pembuat']); ?></strong>
                        </p>
                        <p><?php echo htmlspecialchars($resep['deskripsi']); ?></p>
                        <a href="#" class="btn btn-primary">Lihat Detail Resep</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-resep" style="grid-column: 1 / -1;">
                <p>Belum ada resep yang dibagikan. Jadilah yang pertama!</p>
            </div>
        <?php endif; ?>
    </div>
</div>