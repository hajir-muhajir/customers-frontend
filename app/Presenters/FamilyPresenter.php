<?php
namespace App\Presenters;

use App\DTO\FamilyMember;
use Carbon\Carbon;

class FamilyPresenter
{
    public static function forRow(FamilyMember $f): array
    {
        return [
            'id' => $f->id,
            'relation' => $f->relation,
            'name' => $f->name,
            'dob' => Carbon::parse($f->dob)->format('Y-m-d'),
        ];
    }
}
