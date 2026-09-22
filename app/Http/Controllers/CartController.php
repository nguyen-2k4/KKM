<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CartController extends Controller
{
    // #region Giao diện Giỏ hàng
    public function GioHang(): View
    {
        return view('shop.cart');
    }
    // #endregion
}
