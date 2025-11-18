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
                    <th>Foto</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice as $item)
                    <tr>
                        <td>{{ $item->no_invoice }}</td>
                        <td>{{ $item->created_at }}</td>
                        <td>{{ $item->expired_date }}</td>
                        <td>
                           @if ($item->proof == '-')
                            {{ 'No Paid' }}
                            @else
                            @if ($item->status == 0)
                                {{ 'Wait for Confirmation' }}
                                @else
                                {{ 'Paid' }}
                            @endif
                           @endif
                    </td>
                    <td>
                        <img src="{{ ('storage/invoice/ ' . $item->proof) }}"
                        style="width: 100px;height: 100p" class="me-3" alt="">
                    </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
