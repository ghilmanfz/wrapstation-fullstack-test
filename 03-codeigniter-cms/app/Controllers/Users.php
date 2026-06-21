<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Users extends BaseController
{
    public function index()
    {
        return view('users/index', [
            'title' => 'Customers',
            'users' => model(UserModel::class)->orderBy('user_id', 'DESC')->findAll(),
        ]);
    }

    public function new()
    {
        return view('users/form', ['title' => 'New Customer', 'user' => null]);
    }

    public function create()
    {
        $users = model(UserModel::class);

        if (! $users->insert(['name' => $this->request->getPost('name')])) {
            return redirect()->back()->withInput()->with('errors', $users->errors());
        }

        return redirect()->to('/users')->with('message', 'Customer added.');
    }

    public function edit($id)
    {
        $user = model(UserModel::class)->find($id);
        if (! $user) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('users/form', ['title' => 'Edit Customer', 'user' => $user]);
    }

    public function update($id)
    {
        $users = model(UserModel::class);
        if (! $users->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (! $users->update($id, ['name' => $this->request->getPost('name')])) {
            return redirect()->back()->withInput()->with('errors', $users->errors());
        }

        return redirect()->to('/users')->with('message', 'Customer updated.');
    }

    public function delete($id)
    {
        model(UserModel::class)->delete($id);

        return redirect()->to('/users')->with('message', 'Customer deleted.');
    }
}
