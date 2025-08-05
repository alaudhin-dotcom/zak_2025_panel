<?php

namespace App\Imports;

use App\Models\Open;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class OpenSheetImport implements ToModel, WithStartRow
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
    public function startRow(): int
    {
        return 2; // skip the header row
    }
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Open([
            'email' => $row[0],
            'created' => $row[1],
            'device' => $row[2],
            'event_id' => $this->eventId,
            'leads' => $this->emailer_id,
            'file_name' => $this->fileName
        ]);
    }
}
