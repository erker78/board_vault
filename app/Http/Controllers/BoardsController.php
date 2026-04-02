<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreboardsRequest;
use App\Http\Requests\UpdateboardsRequest;
use App\Models\boards;

class BoardsController extends Controller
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
     * @param  \App\Http\Requests\StoreboardsRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreboardsRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\boards  $boards
     * @return \Illuminate\Http\Response
     */
    public function show(boards $boards)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\boards  $boards
     * @return \Illuminate\Http\Response
     */
    public function edit(boards $boards)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateboardsRequest  $request
     * @param  \App\Models\boards  $boards
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateboardsRequest $request, boards $boards)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\boards  $boards
     * @return \Illuminate\Http\Response
     */
    public function destroy(boards $boards)
    {
        //
    }
}
