<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Product Card</title>

        @vite(['resources/css/app.css'])
    </head>
    <body>
        <div>
            {{ Auth::user()->email }}
        </div>
        <div class="product-card">
            <div class="container">
                <img src="{{ asset('images/iphone_12_.png') }}" alt="Image of an iPhone" class="product-image" style="margin: 10px;">
    
                <h2 class="product-title">iPhone 12</h2>
            </div>
            
            <p>
                $1,099
            </p>
            
            <div>  
                <button class="buy-button">
                    Buy
                </button>
            </div>
        </div>
    </body>