<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&family=Lexend:wght@100..900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: "Lexend"; padding: 20px; 
        height: 90vh;
        display: flex;
        justify-content: center;  
        align-items: center;       
        background: #ffcad4;
        color: #571089
        }
        .form-container { max-width: 500px; background: #f9f9f9; padding: 30px; border-radius: 20px; border: 5px solid #ea84c9; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input { border: 1px solid #571089; width: 100%; padding: 10px; margin-top: 5px; border-radius: 4px; box-sizing: border-box; }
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
        .btn { padding: 12px 25px; margin-top: 20px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; font-family:"Lexend";}
        a.btn { border: none; font-family: "Lexend";}
        .btn-update { background-color: #ea84c9; color: #571089; }
        .btn-kembali { background-color: #f9b4ed ; color: #571089; margin-left: 10px; }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="judul">
            <h1>Edit Item</h1>
            <img src="{{ asset('/images/write.gif')}}" class="HeartGif">  
        </div>

        <form action="/barang/{{ $barang->id }}" method="POST">
            @csrf
            @method('PUT')
            
            <label>Name:</label>
            <input type="text" name="nama" value="{{ $barang->nama }}" required>
            
            <label>Stock:</label>
            <input type="number" name="stok" value="{{ $barang->stok }}" min="0" required>
            
            <label>Price:</label>
            <input type="number" name="harga" value="{{ $barang->harga }}" min="0" required>
            
            <button type="submit" class="btn btn-update">Update</button>
            <a href="/barang" class="btn btn-kembali">Back</a>
        </form>
    </div>
</body>
</html>