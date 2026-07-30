@extends('layouts.admin-panel')

@section('title', 'Produk')

@section('content')
    <div class="page-head">
        <h1>Produk</h1>
    </div>

    <section class="product-grid">
        @forelse($produk as $product)
            <article class="product-card js-product" data-id="{{ $product['id'] }}" data-name="{{ $product['nama_produk'] }}"
                data-category="{{ $product['kategori'] }}" data-price="{{ $product['harga'] }}" data-stock="0">

                <h3>{{ $product['nama_produk'] }}</h3>
                <p>{{ $product['kategori'] }}</p>
                <strong>
                    Rp {{ number_format($product['harga'], 0, ',', '.') }}
                </strong>

            </article>
        @empty

            <div class="text-center">
                <p>Data produk tidak ditemukan.</p>
            </div>
        @endforelse
    </section>
@endsection

@section('modals')
    <div class="modal-backdrop" id="productModal">
        <div class="modal detail-modal">
            <div class="detail-head">
                <div class="detail-row">
                    {{-- <div class="detail-img" id="detailLetter">B</div> --}}
                    <div>
                        <h2 id="detailName">Chils</h2>
                        <p id="detailCategory">Lotion</p>
                        <strong>Stock</strong>
                        <p id="detailStock">130</p>
                    </div>
                </div>
                <button class="close" id="closeProduct" type="button">x</button>
            </div>
            <strong>Description</strong>
            <p>Produk favorit yang cocok untuk kebutuhan rekomendasi berdasarkan kategori, stok, dan riwayat penjualan.</p>
            <strong>History</strong>
            <p>Masuk: 5</p>
            <div class="modal-actions">
                <button class="btn light" id="cancelProduct" type="button">Batal</button>
                <button class="btn" type="button">Simpan</button>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const productModal = document.querySelector('#productModal');
        const closeProduct = document.querySelector('#closeProduct');
        const cancelProduct = document.querySelector('#cancelProduct');
        const detailName = document.querySelector('#detailName');
        const detailCategory = document.querySelector('#detailCategory');
        const detailStock = document.querySelector('#detailStock');
        const detailLetter = document.querySelector('#detailLetter');

        document.querySelectorAll('.js-product').forEach((card) => {
            card.addEventListener('click', () => {
                detailName.textContent = card.dataset.name;
                detailCategory.textContent = card.dataset.category;
                detailStock.textContent = card.dataset.stock;
                detailLetter.textContent = card.dataset.letter;
                productModal.classList.add('show');
            });
        });

        closeProduct.addEventListener('click', () => productModal.classList.remove('show'));
        cancelProduct.addEventListener('click', () => productModal.classList.remove('show'));
        productModal.addEventListener('click', (event) => {
            if (event.target === productModal) productModal.classList.remove('show');
        });
    </script>
@endsection
