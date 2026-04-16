<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendMail implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public $tieu_de;
    public $data;
    public $view;
    public $email;
    public function __construct($tieu_de, $data, $view, $email)
    {
        //
        $this->tieu_de = $tieu_de;
        $this->data = $data;
        $this->view = $view;
        $this->email = $email;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
        Mail::to($this->email)->send(new \App\Mail\MasterMail($this->tieu_de, $this->data, $this->view));
    }
}
