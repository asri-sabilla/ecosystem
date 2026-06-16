@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h2>Keranjang Belanja</h2>

    <table class="table">

        <thead>

            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Total</th>
            </tr>

        </thead>

        <tbody>

            <tr>

                <td>Pupuk Organik</td>
                <td>75.000</td>

                <td>
                    <input type="number"
                        value="1"
                        class="form-control">
                </td>

                <td>75.000</td>

            </tr>

        </tbody>

    </table>

    <div class="text-end">

        <h4>Total: Rp 75.000</h4>

        <a href="/checkout"
            class="btn btn-success">
            Checkout
        </a>

    </div>

</div>

@endsection