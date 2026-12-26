<?php $pageTitle = 'Kelola Booking'; ?>
<main class="container page-section">
    <div class="admin-heading">
        <div>
            <p class="eyebrow">Panel Admin</p>
            <h1>Kelola booking.</h1>
        </div>
        <a class="back-link" href="<?= url('admin') ?>">← Dashboard</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pemesan</th>
                    <th>Destinasi</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Bukti</th>
                    <th>Pembaruan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['bookings'] as $booking): ?>
                    <tr>
                        <td><strong><?= e($booking['booking_code']) ?></strong></td>
                        <td><?= e($booking['user_name']) ?><br><small><?= e($booking['email']) ?></small></td>
                        <td><?= e($booking['destination_name']) ?></td>
                        <td><?= date('d M Y', strtotime($booking['visit_date'])) ?><br><?= (int) $booking['quantity'] ?> tiket</td>
                        <td><?= rupiah((int) $booking['total_price']) ?></td>
                        <td>
                            <?php if ($booking['proof_path']): ?>
                                <a class="text-link" href="<?= asset($booking['proof_path']) ?>" target="_blank">Lihat bukti</a>
                            <?php else: ?>
                                Belum ada
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="post" class="compact-form">
                                <input type="hidden" name="action" value="update_booking">
                                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">
                                <select name="payment_status">
                                    <option value="unpaid" <?= $booking['payment_status'] === 'unpaid' ? 'selected' : '' ?>>Belum bayar</option>
                                    <option value="waiting_verification" <?= $booking['payment_status'] === 'waiting_verification' ? 'selected' : '' ?>>Menunggu verifikasi</option>
                                    <option value="paid" <?= $booking['payment_status'] === 'paid' ? 'selected' : '' ?>>Lunas</option>
                                    <option value="rejected" <?= $booking['payment_status'] === 'rejected' ? 'selected' : '' ?>>Ditolak</option>
                                </select>
                                <select name="status">
                                    <option value="pending" <?= $booking['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="confirmed" <?= $booking['status'] === 'confirmed' ? 'selected' : '' ?>>Terkonfirmasi</option>
                                    <option value="completed" <?= $booking['status'] === 'completed' ? 'selected' : '' ?>>Selesai</option>
                                    <option value="cancelled" <?= $booking['status'] === 'cancelled' ? 'selected' : '' ?>>Dibatalkan</option>
                                </select>
                                <button class="button tiny" type="submit">Simpan</button>
                            </form>
                        </td>
                        <td>
                            <form method="post" onsubmit="return confirm('Hapus data booking ini secara permanen?');">
                                <input type="hidden" name="action" value="delete_booking">
                                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">
                                <button class="danger-link" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
