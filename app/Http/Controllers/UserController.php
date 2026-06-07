<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UmkmModel;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userList = User::orderBy('users.created_at', 'desc')
                            ->leftJoin('umkm_models','umkm_models.User_id','users.id')
                            ->select(
                                'users.id',
                                'name',
                                'users.email',
                                'Nama_umkm',
                                'umkm_models.status'
                            )->get();
        // dd($userList);
        
        return view('user-list.index', compact('userList'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {      
        UmkmModel::where('User_id', $id)->update([
            'status' => 'Active'
        ]);
        session()->flash('success', 'DATA BERHASIL DI UPDATE');
        return redirect()->route('user-list.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
