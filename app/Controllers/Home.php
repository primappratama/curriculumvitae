<?php

namespace App\Controllers;

use App\Models\BiodataModel;
use App\Models\PendidikanModel;
use App\Models\PengalamanModel;
use App\Models\KeahlianModel;
use App\Models\PortofolioModel;

class Home extends BaseController
{
    protected $biodataModel;
    protected $pendidikanModel;
    protected $pengalamanModel;
    protected $keahlianModel;
    protected $portofolioModel;
    
    public function __construct()
    {
        $this->biodataModel = new BiodataModel();
        $this->pendidikanModel = new PendidikanModel();
        $this->pengalamanModel = new PengalamanModel();
        $this->keahlianModel = new KeahlianModel();
        $this->portofolioModel = new PortofolioModel();
    }
    
    public function index()
    {
        $data = [
            'title' => 'Home - CV Prima Pratama',
            'biodata' => $this->biodataModel->find(1),
            'keahlian' => $this->keahlianModel->getKeahlianByKategori(1),
            'pendidikan' => $this->pendidikanModel->getPendidikanByBiodata(1),
            'pengalaman' => $this->pengalamanModel->getPengalamanByBiodata(1),
            'active_menu' => 'home'
        ];
        
        return view('home', $data);
    }
    
    public function pendidikan()
    {
        $data = [
            'title' => 'Pendidikan - CV Prima Pratama',
            'biodata' => $this->biodataModel->find(1),
            'pendidikan' => $this->pendidikanModel->getPendidikanByBiodata(1),
            'active_menu' => 'pendidikan'
        ];
        
        return view('pendidikan', $data);
    }
    
    public function pengalaman()
    {
        $data = [
            'title' => 'Pengalaman - CV Prima Pratama',
            'biodata' => $this->biodataModel->find(1),
            'pengalaman' => $this->pengalamanModel->getPengalamanByBiodata(1),
            'active_menu' => 'pengalaman'
        ];
        
        return view('pengalaman', $data);
    }
    
    public function keahlian()
    {
        $data = [
            'title' => 'Keahlian - CV Prima Pratama',
            'biodata' => $this->biodataModel->find(1),
            'keahlian' => $this->keahlianModel->getKeahlianByKategori(1),
            'active_menu' => 'keahlian'
        ];
        
        return view('keahlian', $data);
    }
    
    public function portofolio()
    {
        $data = [
            'title' => 'Portofolio - CV Prima Pratama',
            'biodata' => $this->biodataModel->find(1),
            'portofolio' => $this->portofolioModel->getPortofolioByBiodata(1),
            'active_menu' => 'portofolio'
        ];
        
        return view('portofolio', $data);
    }
}
