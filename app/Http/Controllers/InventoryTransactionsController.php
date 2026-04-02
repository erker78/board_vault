<?php

namespace App\Http\Controllers;

use App\Http\Requests\Storeinventory_transactionsRequest;
use App\Http\Requests\Updateinventory_transactionsRequest;
use App\Models\inventory_transactions;

class InventoryTransactionsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\Storeinventory_transactionsRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Storeinventory_transactionsRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\inventory_transactions  $inventory_transactions
     * @return \Illuminate\Http\Response
     */
    public function show(inventory_transactions $inventory_transactions)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\inventory_transactions  $inventory_transactions
     * @return \Illuminate\Http\Response
     */
    public function edit(inventory_transactions $inventory_transactions)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Updateinventory_transactionsRequest  $request
     * @param  \App\Models\inventory_transactions  $inventory_transactions
     * @return \Illuminate\Http\Response
     */
    public function update(Updateinventory_transactionsRequest $request, inventory_transactions $inventory_transactions)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\inventory_transactions  $inventory_transactions
     * @return \Illuminate\Http\Response
     */
    public function destroy(inventory_transactions $inventory_transactions)
    {
        //
    }
}
