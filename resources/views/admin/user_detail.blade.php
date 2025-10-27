@extends('layouts.base')
@section('content')
<div>
    @if (isset($details))
    <div class="table-container">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>User ID</th>
                <th>Mobile No</th>
                <th>Address</th>
                <th>Area</th>
                <th>City</th>
                <th>Created At</th>
                <th>updated At</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>1</td>
                <td>5</td>
                <td>9876543210</td>
                <td>123 Street</td>
                <td>Downtown</td>
                <td>New York</td>
                <td>2025-07-06</td>
            </tr>
            <tr>
                <td>2</td>
                <td>7</td>
                <td>8765432109</td>
                <td>456 Avenue</td>
                <td>Midtown</td>
                <td>Chicago</td>
                <td>2025-07-06</td>
            </tr>
        </tbody>
    </table>
</div>
    @foreach ($details as $detail)
    
    
        <tr>
            <td>$detail->id</td>
            <td>$detail->name</td>
            <td>$detail->main_type</td>
            <td>$detail->sub_type</td>
            <td>$detail->cat_image</td>
            <td>$detail->created_at</td>
            <td>$detail->updated_at</td>
            <td>$detail-></td>
            <td></td>
        </tr>
    </table>
    @endforeach


    @else
    You Dont Have A Data Click Here To ADD
    @endif
    
    <table></table>
</div>
@endsection