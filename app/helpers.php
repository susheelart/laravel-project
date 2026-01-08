<?php

// Current admin selected currency
function admin_currency()
{
    return session('admin_currency', config('currency.base'));
}

// Currency symbol
function currency_symbol()
{
    return config('currency.symbols.' . admin_currency(), '₹');
}

// Convert price from base currency
function convert_price($amount)
{
    $rate = config('currency.rates.' . admin_currency(), 1);
    return round($amount * $rate, 2);
}
