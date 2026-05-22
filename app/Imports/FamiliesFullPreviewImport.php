<?php

namespace App\Imports;

use App\Imports\Context\FamiliesImportContext;
use App\Imports\Sheets\{
    FamiliesSheetReader,
    WivesSheetReader,
    ChildrenSheetReader,
    ExtraMembersSheetReader,
    FamilySpecialNeedsSheetReader
};
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterImport;

class FamiliesFullPreviewImport implements WithMultipleSheets, WithEvents
{
    public FamiliesImportContext $context;

    // Readers
    public FamiliesSheetReader $families;
    public WivesSheetReader $wives;
    public ChildrenSheetReader $children;
    public ExtraMembersSheetReader $extraMembers;
    public FamilySpecialNeedsSheetReader $specialNeeds;

   public function __construct($camp_id)
{
    $this->context = new FamiliesImportContext($camp_id);

    $this->families     = new FamiliesSheetReader();
    $this->wives        = new WivesSheetReader();
    $this->children     = new ChildrenSheetReader();
    $this->extraMembers = new ExtraMembersSheetReader();
    $this->specialNeeds = new FamilySpecialNeedsSheetReader();
}

    /**
     * ربط الشيتات حسب ترتيبها في ملف Excel
     */
    public function sheets(): array
    {
        return [
            0 => $this->families,
            1 => $this->wives,
            2 => $this->children,
            3 => $this->extraMembers,
            4 => $this->specialNeeds,
        ];
    }

    /**
     * بعد انتهاء القراءة → بناء الـ Context
     */
    public function registerEvents(): array
    {
        return [
            AfterImport::class => function () {
                $this->context->build(
                    $this->families->rows,
                    $this->wives->rows,
                    $this->children->rows,
                    $this->extraMembers->rows,
                    $this->specialNeeds->rows
                );
            },
        ];
    }
}
