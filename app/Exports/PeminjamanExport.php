<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithDrawings;

class PeminjamanExport implements FromView, ShouldAutoSize, WithStyles, WithDrawings
{
    protected $laporan;
    protected $companyName;
    protected $companyAddress;
    protected $companyPhone;

    protected $from;
    protected $to;
    protected $logo;

    public function __construct($laporan, $companyName, $companyAddress, $companyPhone, $from = null, $to = null, $logo = null)
    {
        $this->laporan = $laporan;
        $this->companyName = $companyName;
        $this->companyAddress = $companyAddress;
        $this->companyPhone = $companyPhone;
        $this->from = $from;
        $this->to = $to;
        $this->logo = $logo;
    }

    public function view(): View
    {
        return view('excel_peminjaman', [
            'laporan' => $this->laporan,
            'companyName' => $this->companyName,
            'companyAddress' => $this->companyAddress,
            'companyPhone' => $this->companyPhone,
            'from' => $this->from,
            'to' => $this->to
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        // Add specific column widths if AutoSize isn't perfect, but AutoSize is usually good.
        // We can styling here if needed, but Blade inline styles usually carry over for basic borders/colors.
        return []; 
    }

    public function drawings()
    {
        if ($this->logo && file_exists($this->logo)) {
            $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('Company Logo');
            $drawing->setPath($this->logo);
            $drawing->setHeight(80);
            $drawing->setCoordinates('A1');
            $drawing->setOffsetX(10);
            $drawing->setOffsetY(10);
            
            return [$drawing];
        }

        return [];
    }
}
