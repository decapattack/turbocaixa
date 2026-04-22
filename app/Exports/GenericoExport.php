<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class GenericoExport implements FromView, ShouldAutoSize
{
    protected string $view;
    protected $dados;

    public function __construct(string $view, $dados)
    {
        $this->view = $view;
        $this->dados = $dados;
    }

    public function view(): View
    {
        return view($this->view, [
            'dados' => $this->dados,
            'is_excel' => true
        ]);
    }
}
