<!DOCTYPE html>
<html lang="en">
<head>
     @include('home.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style type="text/css">
        .div_center
        {
            display:flex;
            justify-content:center;
            align-items:center;
            margin:60px;
        }

        table
        {
            border:2px solid black;
            text-align:center;
            width:800px;
        }
        th
        {
            border:2px solid skyblue;
            background-color:black;
            font-size:19px;
            color:white;
            font-weight:bold;
            text-align:center;
        }
        td
        {
            border:1px solid skyblue;
            padding:10px;
        }
        </style>
</head>
<body>
    <div class="hero_area">
     <!-- start header section -->
    @include('home.header')
    <!-- end header section -->
     
    <div class="div_center">
        <table>
            <tr>
                <th>Product Name</th>
                <th>Price</th>
                <th>Delivery Status</th>
                <th>Image</th>
            </tr>

            @foreach($order as $order)
            <tr>
                <td>{{$order->product->title}}</td>
                <td>{{$order->product->price}}</td>
                <td>{{$order->status}}</td>
                <td>
                    <img height="150" width="200" src="products/{{$order->product->image}}">
                </td>
            </tr>
            @endforeach

</table>
</div>
     @include('home.footer')
</body>
</html>