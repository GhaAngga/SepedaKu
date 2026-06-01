```php
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= $title ?></title>

<style>
body{
    font-family: Arial, sans-serif;
    color:#333;
    background:#fff;
    margin:0;
    padding:30px;
}

.invoice{
    max-width:900px;
    margin:auto;
    background:#fff;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    margin-bottom:30px;
    border-bottom:3px solid #27ae60;
    padding-bottom:20px;
}

.logo{
    font-size:30px;
    font-weight:bold;
    color:#27ae60;
}

.logo span{
    color:#333;
}

.company{
    text-align:right;
    font-size:14px;
}

.invoice-title{
    margin:25px 0;
}

.invoice-title h1{
    margin:0;
    color:#27ae60;
}

.info-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:30px;
    margin-bottom:30px;
}

.info-box{
    border:1px solid #ddd;
    padding:15px;
    border-radius:8px;
}

.info-box h4{
    margin-top:0;
    margin-bottom:10px;
    color:#27ae60;
}

.table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

.table th{
    background:#27ae60;
    color:#fff;
    padding:12px;
    text-align:left;
}

.table td{
    border:1px solid #ddd;
    padding:12px;
}

.text-right{
    text-align:right;
}

.total-box{
    width:300px;
    margin-left:auto;
    margin-top:20px;
}

.total-row{
    display:flex;
    justify-content:space-between;
    padding:10px 0;
    border-bottom:1px solid #ddd;
}

.total-row.grand{
    font-size:20px;
    font-weight:bold;
    color:#27ae60;
}

.badge{
    display:inline-block;
    padding:5px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

.success{
    background:#d4edda;
    color:#155724;
}

.warning{
    background:#fff3cd;
    color:#856404;
}

.danger{
    background:#f8d7da;
    color:#721c24;
}

.footer{
    margin-top:50px;
    text-align:center;
    font-size:13px;
    color:#666;
}

.no-print{
    text-align:center;
    margin-bottom:20px;
}

.btn{
    display:inline-block;
    padding:10px 20px;
    background:#27ae60;
    color:#fff;
    text-decoration:none;
    border-radius:5px;
}

@media print{
    .no-print{
        display:none;
    }

    body{
        padding:0;
    }

    .invoice{
        max-width:100%;
    }
}
</style>
</head>
<body>

<div class="no-print">
    <a href="javascript:window.print()" class="btn">
        🖨 Cetak Invoice
    </a>
</div>

<div class="invoice">

    <div class="header">

        <div>
            <div class="logo">
                🚲 Sepeda<span>Ku</span>
            </div>

            <small>
                Invoice Penyewaan Sepeda
            </small>
        </div>

        <div class="company">
            <strong>SepedaKu Rental</strong><br>
            Indonesia<br>
            support@sepedaku.com
        </div>

    </div>

    <div class="invoice-title">

        <h1>INVOICE</h1>

        <p>
            Nomor Booking:
            <strong><?= $booking->kode_booking ?></strong>
        </p>

    </div>

    <div class="info-grid">

        <div class="info-box">

            <h4>Data Penyewa</h4>

            <p>
                <strong><?= $booking->nama_penyewa ?></strong>
            </p>

            <p>
                <?= $booking->no_whatsapp ?>
            </p>

            <p>
                <?= nl2br($booking->alamat) ?>
            </p>

        </div>

        <div class="info-box">

            <h4>Informasi Sewa</h4>

            <p>
                Tanggal Sewa:
                <strong>
                    <?= date('d M Y', strtotime($booking->tanggal_sewa)) ?>
                </strong>
            </p>

            <p>
                Tanggal Kembali:
                <strong>
                    <?= date('d M Y', strtotime($booking->tanggal_kembali)) ?>
                </strong>
            </p>

            <p>
                Durasi:
                <strong>
                    <?= $booking->durasi_hari ?> Hari
                </strong>
            </p>

            <p>
                Status:
                <?php
                $class='warning';

                if($booking->status=='dikonfirmasi'){
                    $class='success';
                }elseif($booking->status=='dibatalkan'){
                    $class='danger';
                }
                ?>

                <span class="badge <?= $class ?>">
                    <?= ucfirst($booking->status) ?>
                </span>
            </p>

        </div>

    </div>

    <table class="table">

        <thead>
            <tr>
                <th>Nama Sepeda</th>
                <th>Harga/Hari</th>
                <th>Durasi</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach($items as $item): ?>

            <tr>

                <td>
                    <?= $item['nama_sepeda'] ?? '-' ?>
                </td>

                <td>
                    Rp <?= number_format($item['harga'],0,',','.') ?>
                </td>

                <td>
                    <?= $booking->durasi_hari ?> Hari
                </td>

                <td class="text-right">
                    Rp <?= number_format($item['subtotal'],0,',','.') ?>
                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

    <div class="total-box">

        <div class="total-row grand">

            <span>Total</span>

            <span>
                Rp <?= number_format($total,0,',','.') ?>
            </span>

        </div>

    </div>

    <?php if($payment): ?>

    <div style="margin-top:30px;">

        <h3>Informasi Pembayaran</h3>

        <p>
            Metode:
            <strong><?= ucfirst($payment->metode) ?></strong>
        </p>

        <p>
            Status:
            <strong><?= ucfirst($payment->status) ?></strong>
        </p>

    </div>

    <?php endif; ?>

    <div class="footer">

        <p>
            Terima kasih telah menggunakan layanan SepedaKu.
        </p>

        <p>
            Invoice dicetak pada
            <?= date('d M Y H:i') ?>
        </p>

    </div>

</div>

</body>
</html>
```
