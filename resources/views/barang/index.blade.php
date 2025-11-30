<!DOCTYPE html>
<html>
<head>
    <title>Daftar Barang</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&family=Lexend:wght@100..900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: "Lexend"; padding: 20px; 
        height: 90vh;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;  
        align-items: center;       
        background: #ffcad4;
        color: #571089
        }
        table { border-collapse: collapse; width: 100%; margin-top: 40px; background: white; width: 80%; }
        th { border: 3px solid #571089; padding: 12px; text-align: left; }
        td { border: 3px solid #571089; padding: 12px; text-align: center; }
        th { background-color: #f9b4ed; color: #571089; }
        .judul {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .HeartGif{
            width: 50px;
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

        .btn{ padding: 8px 15px; text-decoration: none; color: white; border-radius: 4px; display: inline-block; margin: 2px; font-family: "Lexend"; border: none; }
        .btn-tambah { border: 3px solid #571089; background-color: white; color: #571089; }
        .btn-detail { background-color: #f9b4ed ; color: #571089;  }
        .btn-edit { background-color: #ff7096; color: #571089; }
        .btn-hapus { background-color: #ff477e;   }
    </style>
</head>
<body>
    <div class="judul">
        <img src="{{ asset('/images/heartgif.gif')}}" class="HeartGif">
        <h1>Audrey's Corner</h1>
        <img src="{{ asset('/images/heartgif.gif')}}" class="HeartGif">
    </div>
    
    <a href="/barang/create" class="btn btn-tambah">+ Add Item</a>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Stock</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barang as $index => $barang)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td style="text-align: left;">{{ $barang->nama }}</td>
                <td>{{ $barang->stok }} pcs</td>
                <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                <td>
                    <a href="/barang/{{ $barang->id }}" class="btn btn-detail">Detail</a>
                    <a href="/barang/{{ $barang->id }}/edit" class="btn btn-edit">Edit</a>
                    
                    <form id="deleteForm{{ $barang->id }}" action="/barang/{{ $barang->id }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-hapus" onclick="confirmDelete({{ $barang->id }})">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;">No items available</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
</body>
<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        imageUrl: '{{ asset("/images/shock.gif") }}',
        imageWidth: 200,
        imageHeight: 200,
        showCancelButton: true,
        confirmButtonColor: '#ff7096',
        cancelButtonColor: '#ff477e',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('deleteForm' + id).submit();
        }
    });
}
</script>
</html>