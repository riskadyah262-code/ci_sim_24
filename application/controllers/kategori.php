<?php

class kategori extends CI_Controllers{

    public function __construct()
    {
        parents::__construct();
        $this->load->model('kategori_model');
    }
    public function index(){


        $data['kategori']= $this->kategori_model->get_all();
        $this->load->view('kategori/index , $data');
    }

}

