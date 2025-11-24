<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReporteVentasMail extends Mailable
{
    public $pdf;
    public $fecha_inicial;
    public $fecha_fin;
    public $cliente;

    public function __construct($pdf, $fecha_inicial, $fecha_fin, $cliente)
    {
        $this->pdf = $pdf;
        $this->fecha_inicial = $fecha_inicial;
        $this->fecha_fin = $fecha_fin;
        $this->cliente = $cliente;
    }

    public function build()
    {
       return $this->subject('Reporte de Ventas')
                   ->view('administrador.mail.reporte_ventas', [
                       'fecha_inicial' => $this->fecha_inicial,
                       'fecha_fin' => $this->fecha_fin,
                       'cliente' => $this->cliente
                   ])
                   ->attachData($this->pdf, 'reporte_ventas.pdf', [
                       'mime' => 'application/pdf'
                   ]);
    }
}
