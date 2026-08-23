<?php

namespace App\Controllers;

use App\Models\DashboardModel;

class Dashboard extends BaseController
{
    public function index()
    {
        return view('dashboard_view');
    }

    public function guardarDatos()
    {
        $model = new DashboardModel();

        $data = [
            'descripcion' => $this->request->getPost('descripcion'),
            'monto'       => $this->request->getPost('monto'),
        ];

        // Lógica de guardado o validación
        // $model->guardarDato($data);

        return redirect()->to('/dashboard')->with('msg', '¡Datos guardados con éxito!');
    }

    public function registrarUsuario()
    {
        $model = new DashboardModel();

        $data = [
            'nombre'   => $this->request->getPost('nombre'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ];

        // $model->registrarUsuario($data);

        return redirect()->to('/dashboard')->with('msg', '¡Usuario registrado correctamente!');
    }
}