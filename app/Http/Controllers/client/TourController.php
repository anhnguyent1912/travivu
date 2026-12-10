<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\client\tour;

class TourController extends Controller
{
    private $tour;

    public function __construct()
    {
        $this->tour = new tour();
    }
    public function index(Request $request)
    {
        $filters = $request->validate([
            'domain' => ['nullable', 'in:b,t,n'],
            'destination' => ['nullable', 'string', 'max:255'],
            'duration' => ['nullable', 'string', Rule::in(array_keys(tour::DURATIONS))],
            'min_price' => ['nullable', 'numeric', 'between:100000,10000000'],
            'max_price' => ['nullable', 'numeric', 'between:100000,10000000'],
            'sort' => ['nullable', 'in:default,new,old,high-to-low,low-to-high'],
        ], [
            'domain.in' => 'Khu vực không hợp lệ.',
            'duration.in' => 'Thời gian tour không hợp lệ.',
            'min_price.numeric' => 'Giá thấp nhất phải là số.',
            'max_price.numeric' => 'Giá cao nhất phải là số.',
            'min_price.between' => 'Giá phải từ 100.000 đến 10.000.000 VND.',
            'max_price.between' => 'Giá phải từ 100.000 đến 10.000.000 VND.',
            'sort.in' => 'Cách sắp xếp không hợp lệ.',

        ]);

        if (
            isset($filters['min_price'], $filters['max_price'])
            && $filters['min_price'] > $filters['max_price']
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'max_price' => 'Giá cao nhất phải lớn hơn hoặc bằng giá thấp nhất.',
            ]);
        }

        $title = 'Tour';
        $tours = $this->tour->filterTour($filters);
        $domain = $this->tour->getDomain(true);

        return view('clients.tour', compact('title', 'tours', 'domain') + ['durations' => tour::DURATIONS]);
    }
}
