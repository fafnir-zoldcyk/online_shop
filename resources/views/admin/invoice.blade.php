@extends('template')
@section('content')
<div class="container py-5" style="margin-bottom: 10%">
    <h2 class="mb-4">Invoice</h2>
    <hr>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>No invoice</th>
                    <th>Date</th>
                    <th>Due Date</th>
                    <th>Status Invoice</th>
                    <th>Bukti</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice as $item)
                <form action="{{ route('admin.invoice.update', Crypt::encrypt($item->no_invoice)) }}" method="post">
                    @csrf
                    <tr>
                        <td>{{ $item->no_invoice }}</td>
                        <td>{{ $item->created_at }}</td>
                        <td>{{ $item->expired_date }}</td>
                        <td><select name="status" id="status">
                            <option value="0" {{ $item->status == 0? 'selected' : '' }}>No Paid</option>
                            <option value="1" {{ $item->status == 1? 'selected' : '' }}>Paid</option>
                        </select>
                    </td>
                    <td>
                        <img src="{{ asset('invoice/'.$item->proof) }}"
                        style="width: 100px;height: 100p" class="me-3" alt="product">
                    </td>
                        <td>
                            <input type="submit" value="Change Status" name="change" class="btn btn-sm btn-warning">
                        </td>
                    </tr>
                </form>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
