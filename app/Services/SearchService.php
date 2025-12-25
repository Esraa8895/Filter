<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class SearchService
{
    protected Builder $query;
    protected Request $request;

    public function __construct(Builder $query, Request $request)
    {
        $this->query = $query;
        $this->request = $request;
    }

    public function apply()
    {

        if ($this->request->filled('keyword')) {
            $this->query->keyword($this->request->keyword);
        }
        $minPrice = $this->request->input('min_price');
        $maxPrice = $this->request->input('max_price');
        $this->query->priceBetween($minPrice, $maxPrice);
        if ($this->request->filled('status')) {
            $this->query->status($this->request->status);
        }

        $fromDate = $this->request->input('from_date');
        $toDate = $this->request->input('to_date');
        $this->query->createdBetween($fromDate, $toDate);
        $orderBy  = $this->request->input('order_by', 'created_at');
        $orderDir = $this->request->input('order_dir', 'desc');


        if (!in_array(strtolower($orderDir), ['asc', 'desc'])) {
            $orderDir = 'desc';
        }
        $this->query->orderBy($orderBy, $orderDir);


        return $this->query;
    }


}
