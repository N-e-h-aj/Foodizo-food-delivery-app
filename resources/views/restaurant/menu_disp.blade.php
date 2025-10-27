@extends('layouts.base')
@section('title', 'Menu Page')
@section('content')
    <BR />
    @if (!empty($Success))
       <div class="alert-success"> {{ $Success }}</div>
    @endif
    <section class="section" style="text-align:center">
        <a href="{{ Route("menu.create") }}"><button class="card-button">Add Menu Item</button></a>
    </section>
    @if ($menu_items->empty())
        <section class="section">
            <div class="grid">
                @foreach ($menu_items as $menu_item)
                    <div class="{{$menu_item->is_avail == 1 ? "card" : "product-card" }}">
                        <img src="{{ asset("storage/" . $menu_item->image_url) }}" class="product-image" alt="Restaurant 2">
                        <div>

                            <h3>{{$menu_item->name}}</h3>
                            <p>{{$menu_item->description}}</p>
                            <p><b>Price : </b>{{$menu_item->price}}</p>
                            <a href="{{ Route('menu.edit', $menu_item->id) }}">
                                <button class="card-button">Edit</button></a>
                            <form style="display: inline-flex;" onsubmit="return confirm('Are You Sure You Want to Delete this ?')"
                                action="{{ Route('menu.destroy', $menu_item->id) }}" method="post">
                                @csrf
                                @method('delete')
                                <input class="card-button" type="submit" value="Delete">
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

@endsection