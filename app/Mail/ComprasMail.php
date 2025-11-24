<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ComprasMail extends Mailable
{
    public $pdf;
    public $fecha_inicial;
    public $fecha_fin;
    public $empleado;
    public $proveedor;

    public function __construct($pdf, $fecha_inicial, $fecha_fin, $empleado, $proveedor)
    {
        $this->pdf = $pdf;
        $this->fecha_inicial = $fecha_inicial;
        $this->fecha_fin = $fecha_fin;
        $this->empleado = $empleado;
        $this->proveedor = $proveedor;
    }

    public function build()
    {
       return $this->subject('Reporte de Ventas')
                   ->view('administrador.mail.reporte_compras', [
                       'fecha_inicial' => $this->fecha_inicial,
                       'fecha_fin' => $this->fecha_fin,
                       'empleado' => $this->empleado,
                       'proveedor' => $this->proveedor
                   ])
                   ->attachData($this->pdf, 'reporte_compras.pdf', [
                       'mime' => 'application/pdf'
                   ]);
    }
}
