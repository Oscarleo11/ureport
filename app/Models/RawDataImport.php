<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RawDataImport extends Model
{
    protected $table = 'raw_data_imports';
    protected $guarded = [];

    /**
     */
    protected $casts = [
        'DateOfLastPayment' => 'date',
        'StartDate' => 'date',
        'ExpectedEndDate' => 'date',
        'RealEndDate' => 'date',
        'DelinquencyDate' => 'date',
        'DateOfBirth' => 'date',
        'NationalIDIssueDate' => 'date',
        'NationalIDExpirationDate' => 'date',
        'PassportIssueDate' => 'date',
        'PassportExpirationDate' => 'date',
        'ResidencePermitIssueDate' => 'date',
        'ResidencePermitExpirationDate' => 'date',
        'DrivingLicenseIssueDate' => 'date',
        'DrivingLicenseExpirationDate' => 'date',
        'ConsularCardIssueDate' => 'date',
        'ConsularCardExpirationDate' => 'date',
        'IDDocumentIssueDate' => 'date',
        'IDDocumentExpirationDate' => 'date',
        'ValuationDate' => 'date',
        'EstablishmentDate' => 'date',
        'SR_NationalIDIssueDate' => 'date',
        'SR_NationalIDExpirationDate' => 'date',
        'SR_ConsularCardIssueDate' => 'date',
        'SR_IDDocumentIssueDate' => 'date',
        'SR_IDDocumentExpirationDate' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}