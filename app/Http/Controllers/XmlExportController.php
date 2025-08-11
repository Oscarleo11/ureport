<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Response;
use App\Models\XmlContract;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class XmlExportController extends Controller
{
    public function generate(Request $request)
    {
        $month = $request->query('month');
        $year = $request->query('year');

        if (!$month || !$year) {
            return redirect()->back()->with('error', 'Veuillez spécifier le mois et l\'année pour exporter.');
        }

        $contracts = XmlContract::where('import_month', $month)
            ->where('import_year', $year)
            ->get();

        if ($contracts->isEmpty()) {
            return redirect()->back()->with('error', "Aucun contrat trouvé pour $month/$year.");
        }

        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><Batch></Batch>');

        foreach ($contracts as $c) {
            $contractNode = $xml->addChild('Contract');
            $contractNode->addChild('ContractCode', $c->ContractCode);

            // ContractData
            $contractData = $contractNode->addChild('ContractData');
            $contractData->addChild('Consented', $c->Consented);
            $contractData->addChild('ConsentCode', htmlspecialchars($c->ConsentCode));
            $contractData->addChild('Branch', htmlspecialchars($c->Branch));
            $contractData->addChild('PhaseOfContract', htmlspecialchars($c->PhaseOfContract));
            $contractData->addChild('ContractStatus', htmlspecialchars($c->ContractStatus));
            $contractData->addChild('TransferStatus', htmlspecialchars($c->TransferStatus));
            $contractData->addChild('TypeOfContract', htmlspecialchars($c->TypeOfContract));
            $contractData->addChild('PurposeOfFinancing', htmlspecialchars($c->PurposeOfFinancing));
            $contractData->addChild('InterestRate', $c->InterestRate);
            $contractData->addChild('CurrencyOfContract', $c->CurrencyOfContract);
            $contractData->addChild('MethodOfPayment', htmlspecialchars($c->MethodOfPayment));

            foreach (["TotalAmount","OutstandingAmount","PastDueAmount","AdditionalFeesSum","AdditionalFeesPaid","TotalMonthlyPayment","CreditUsageInLast30Days"] as $field) {
                $node = $contractData->addChild($field);
                $node->addChild('Value', $c->$field);
                $node->addChild('Currency', $c->CurrencyOfContract);
            }

            $contractData->addChild('PastDueDays', $c->PastDueDays);
            $contractData->addChild('NumberOfDueInstallments', $c->NumberOfDueInstallments);
            $contractData->addChild('StartDate', $c->StartDate);
            $contractData->addChild('ExpectedEndDate', $c->ExpectedEndDate);
            $contractData->addChild('NegativeStatusOfContract', htmlspecialchars($c->NegativeStatusOfContract));
            $contractData->addChild('EffectiveCreditRate', $c->EffectiveCreditRate);
            $contractData->addChild('ContractLifetime', $c->ContractLifetime);
            $contractData->addChild('StateOfContract', htmlspecialchars($c->StateOfContract));
            $contractData->addChild('BelongsToGroup', htmlspecialchars($c->BelongsToGroup));
            $contractData->addChild('NatureOfGrantedCredit', htmlspecialchars($c->NatureOfGrantedCredit));
            $contractData->addChild('CreditTerm', htmlspecialchars($c->CreditTerm));
            $contractData->addChild('CreditType', htmlspecialchars($c->CreditType));
            $contractData->addChild('RecipientType', htmlspecialchars($c->RecipientType));
            $contractData->addChild('InitialCreditTerm', htmlspecialchars($c->InitialCreditTerm));

            // Collateral
            $collateral = $contractNode->addChild('Collateral');
            $collateral->addChild('CollateralCode', htmlspecialchars($c->CollateralCode));
            $collateral->addChild('CollateralType', htmlspecialchars($c->CollateralType));
            $collateral->addChild('CollateralDescription', htmlspecialchars($c->CollateralDescription));
            $collateralValue = $collateral->addChild('CollateralValue');
            $collateralValue->addChild('Value', $c->CollateralValue);
            $collateralValue->addChild('Currency', $c->CurrencyOfContract);
            $collateral->addChild('ValuationDate', $c->ValuationDate);

            // Individual or Company
            $clientType = strtoupper($c->ClientType ?? '');
            if ($clientType === 'RETAIL') {
                $individual = $contractNode->addChild('Individual');
                $individual->addChild('CustomerCode', htmlspecialchars($c->CustomerCode));
                $individual->addChild('PresentSurname', htmlspecialchars($c->PresentSurname));
                $individual->addChild('FirstName', htmlspecialchars($c->FirstName));
                $individual->addChild('FullName', htmlspecialchars($c->FullName));
                $individual->addChild('MothersMaidenName', htmlspecialchars($c->MothersMaidenName));
                $individual->addChild('ClassificationOfIndividual', htmlspecialchars($c->ClassificationOfIndividual));
                $individual->addChild('Gender', htmlspecialchars($c->Gender));
                $individual->addChild('DateOfBirth', $c->DateOfBirth);
                $individual->addChild('CountryOfBirth', htmlspecialchars($c->CountryOfBirth));
                $individual->addChild('PlaceOfBirth', htmlspecialchars($c->PlaceOfBirth));
                $individual->addChild('MaritalStatus', htmlspecialchars($c->MaritalStatus));
                $individual->addChild('SocialStatus', htmlspecialchars($c->SocialStatus));
                $individual->addChild('Residency', htmlspecialchars($c->Residency));
                $individual->addChild('Nationality', htmlspecialchars($c->Nationality));
                $individual->addChild('Employment', htmlspecialchars($c->Employment));
                $individual->addChild('Education', htmlspecialchars($c->Education));
                $individual->addChild('PhoneNumber', htmlspecialchars($c->PhoneNumber));
                $individual->addChild('ProfessionalCategory', htmlspecialchars($c->ProfessionalCategory));
                $individual->addChild('PaiementIncident', $c->PaiementIncident);
                $individual->addChild('NegativeStatusOfIndividual', htmlspecialchars($c->NegativeStatusOfIndividual));

                // IdentificationNumbers : priorité NationalID > Passport > IDDocument
                $ident = $individual->addChild('IdentificationNumbers');
                if (!empty($c->NationalID)) {
                    $ident->addChild('NationalID', htmlspecialchars($c->NationalID));
                    $ident->addChild('NationalIDIssueDate', $c->NationalIDIssueDate);
                    $ident->addChild('NationalIDExpirationDate', $c->NationalIDExpirationDate);
                } elseif (!empty($c->PassportNumber)) {
                    $ident->addChild('PassportNumber', htmlspecialchars($c->PassportNumber));
                    $ident->addChild('PassportIssueDate', $c->PassportIssueDate);
                    $ident->addChild('PassportExpirationDate', $c->PassportExpirationDate);
                } elseif (!empty($c->IDDocumentNumber)) {
                    $ident->addChild('IDDocumentNumber', htmlspecialchars($c->IDDocumentNumber));
                    $ident->addChild('IDDocumentIssueDate', $c->IDDocumentIssueDate);
                    $ident->addChild('IDDocumentExpirationDate', $c->IDDocumentExpirationDate);
                }
                // Toujours ajouter les champs pays/autorité si présents
                if (!empty($c->IDDocumentIssuerCountry)) {
                    $ident->addChild('IDDocumentIssuerCountry', htmlspecialchars($c->IDDocumentIssuerCountry));
                }
                if (!empty($c->IDDocumentIssueAuthority)) {
                    $ident->addChild('IDDocumentIssueAuthority', htmlspecialchars($c->IDDocumentIssueAuthority));
                }

                $individual->addChild('MainAddress')->addChild('AddressLine', htmlspecialchars($c->AddressLine));
                $individual->addChild('Contacts')->addChild('MobilePhone', htmlspecialchars($c->MobilePhone));
            } elseif ($clientType === 'CORPORATE') {
                $company = $contractNode->addChild('Company');
                $company->addChild('CustomerCode', htmlspecialchars($c->CustomerCode));
                $company->addChild('CompanyName', htmlspecialchars($c->CompanyName));
                $company->addChild('TradeName', htmlspecialchars($c->TradeName));
                $company->addChild('Residency', htmlspecialchars($c->Residency));
                $company->addChild('Nationality', htmlspecialchars($c->Nationality));
                $company->addChild('Sigle', htmlspecialchars($c->Sigle));
                $company->addChild('EconomicStatus', htmlspecialchars($c->EconomicStatus));
                $company->addChild('AnnualSales', $c->AnnualSales);
                $company->addChild('LegalForm', htmlspecialchars($c->LegalForm));
                $company->addChild('BusinessStatus', htmlspecialchars($c->BusinessStatus));
                $company->addChild('EstablishmentDate', $c->EstablishmentDate);
                $company->addChild('IndustrySector', htmlspecialchars($c->IndustrySector));
                $company->addChild('PaiementIncident', $c->PaiementIncident);

                $id = $company->addChild('IdentificationNumbers');
                $id->addChild('RegistrationNumber', htmlspecialchars($c->RegistrationNumber));
                $id->addChild('RegistrationNumberIssuerCountry', htmlspecialchars($c->RegistrationNumberIssuerCountry));
                $id->addChild('TaxNumber', htmlspecialchars($c->TaxNumber));
                $id->addChild('TaxNumberIssuerCountry', htmlspecialchars($c->TaxNumberIssuerCountry));

                $company->addChild('MainAddress')->addChild('AddressLine', htmlspecialchars($c->AddressLine));
                $company->addChild('Contacts')->addChild('FixedLine', htmlspecialchars($c->FixedLine));
            }

            // SubjectRole
            $subject = $contractNode->addChild('SubjectRole');
            $subject->addChild('CustomerCode', htmlspecialchars($c->CustomerCode));
            $subject->addChild('RoleOfCustomer', 'MainDebtor');
        }

        // Générer le fichier temporaire
        $filename = 'export' . now()->format('Ymd_His') . '.xml';
        $filePath = storage_path("app/public/{$filename}");
        $xml->asXML($filePath);

        return response()->download($filePath)->deleteFileAfterSend(true);
    }

    private function addMoney($parent, $name, $value)
    {
        $node = $parent->addChild($name);
        $node->addChild('Value', $value);
        $node->addChild('Currency', 'XOF');
    }
}
