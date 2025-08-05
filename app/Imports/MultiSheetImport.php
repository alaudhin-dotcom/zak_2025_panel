<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MultiSheetImport implements WithMultipleSheets
{
    protected $eventId;
    protected $emailer_id;
    protected $fileName;


    public function __construct($eventId, $emailer_id, $fileName)
    {
        $this->eventId = $eventId;
        $this->emailer_id = $emailer_id;
        $this->fileName = $fileName;
    }
    public function sheets(): array
    {
        return [
            0 => new OpenSheetImport($this->eventId, $this->emailer_id, $this->fileName),
            1 => new ClickSheetImport($this->eventId, $this->emailer_id, $this->fileName),
            2 => new BounceSheetImport($this->eventId, $this->emailer_id, $this->fileName),
            3 => new UnopenSheetImport($this->eventId, $this->emailer_id, $this->fileName),
            4 => new UnsubscribeSheetImport($this->eventId, $this->emailer_id, $this->fileName),
        ];
    }
}
