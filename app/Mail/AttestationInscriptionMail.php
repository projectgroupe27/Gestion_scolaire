<?php

namespace App\Mail;

use App\Models\Inscription;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class AttestationInscriptionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Inscription $inscription) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Attestation d\'inscription — ' . $this->inscription->annee_academique,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.attestation',
        );
    }

    public function attachments(): array
    {
        $inscription = $this->inscription;
        $pdf = Pdf::loadView('inscriptions.attestation', compact('inscription'))
            ->setPaper('a4', 'portrait');

        $nom = strtoupper($inscription->etudiant->nom) . '_' . $inscription->etudiant->prenom;

        return [
            Attachment::fromData(
                fn () => $pdf->output(),
                "attestation_{$nom}.pdf"
            )->withMime('application/pdf'),
        ];
    }
}