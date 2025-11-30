<!DOCTYPE html>
<html>
<head>
    <title>Detail Barang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&family=Lexend:wght@100..900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: "Lexend"; padding: 20px; 
        height: 100vh;
        display: flex;
        justify-content: center;  
        align-items: center;       
        background: #ffcad4;
        color: #571089    
        }
        .detail-card { max-width: 500px; background: #f9f9f9; padding: 30px; border-radius: 20px; border: 5px solid #ea84c9 }
        .detail-item {  border-radius: 3px;border: 1px solid #571089; margin: 15px 0; padding: 10px; background: white; border-left: 4px solid palevioletred; }
        .label { font-weight: bold; color: #555; }
        .value { font-size: 18px; margin-top: 5px; }
        .judul {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .HeartGif{
            width: 70px;
            height: auto;
        }
        .btn {
            transition: transform 0.2s ease;
            box-shadow: 0 3px 6px rgba(0,0,0,0.15); 
        }

        .btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 12px rgba(0,0,0,0.25); 
        }
        .btn { padding: 12px 25px; margin-top: 20px; background-color: #f9b4ed ; color: #571089; text-decoration: none; border-radius: 4px; display: inline-block; }
    </style>
</head>
<body>
    
    
    @if($barang)
    <div class="detail-card">
        <div class="judul">
            <h1>Details</h1>
            <img src="{{ asset('/images/kucing.gif')}}" class="HeartGif">
        </div>
        <div class="detail-item">
            <div class="label">Name:</div>
            <div class="value">{{ $barang->nama }}</div>
        </div>
        
        <div class="detail-item">
            <div class="label">Stock:</div>
            <div class="value">{{ $barang->stok }} pcs</div>
        </div>
        
        <div class="detail-item">
            <div class="label">Price:</div>
            <div class="value">Rp {{ number_format($barang->harga, 0, ',', '.') }}</div>
        </div>
        
        <div class="detail-item">
            <div class="label">Total Stock Value:</div>
            <div class="value">Rp {{ number_format($barang->stok * $barang->harga, 0, ',', '.') }}</div>
        </div>
        
        <a href="/barang" class="btn">Kembali</a>
    </div>
    @else
    <p>Barang tidak ditemukan</p>
    @endif
</body>
</html>