<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('xml_contracts', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('import_month');
            $table->unsignedSmallInteger('import_year');
            $table->string('source_filename');
            $table->string('ClientType');
            $table->string('CifId');

            // Contract
            $table->string('ContractCode')->nullable();
            $table->string('ConsentCode')->nullable();
            $table->string('Branch')->nullable();
            $table->string('PhaseOfContract')->nullable();
            $table->string('ContractStatus')->nullable();
            $table->string('TransferStatus')->nullable();
            $table->string('TypeOfContract')->nullable();
            $table->string('PurposeOfFinancing')->nullable();
            $table->string('InterestRate')->nullable();
            $table->string('CurrencyOfContract')->nullable();
            $table->string('MethodOfPayment')->nullable();
            $table->string('TotalAmount')->nullable();
            $table->string('OutstandingAmount')->nullable();
            $table->string('PastDueAmount')->nullable();
            $table->string('PastDueDays')->nullable();
            $table->string('NumberOfDueInstallments')->nullable();
            $table->string('AdditionalFeesSum')->nullable();
            $table->string('AdditionalFeesPaid')->nullable();
            $table->string('TotalMonthlyPayment')->nullable();
            $table->string('PaymentPeriodicity')->nullable();
            $table->string('CreditUsageInLast30Days')->nullable();
            $table->date('StartDate')->nullable();
            $table->date('ExpectedEndDate')->nullable();
            $table->string('NegativeStatusOfContract')->nullable();
            $table->string('EffectiveCreditRate')->nullable();
            $table->string('ContractLifetime')->nullable();
            $table->string('StateOfContract')->nullable();
            $table->string('BelongsToGroup')->nullable();
            $table->string('NatureOfGrantedCredit')->nullable();
            $table->string('CreditTerm')->nullable();
            $table->string('CreditType')->nullable();
            $table->string('RecipientType')->nullable();
            $table->string('InitialCreditTerm')->nullable();
            $table->string('Consented')->nullable();

            // Collateral
            $table->string('CollateralCode')->nullable();
            $table->string('CollateralType')->nullable();
            $table->string('CollateralDescription')->nullable();
            $table->string('CollateralValue')->nullable();
            $table->date('ValuationDate')->nullable();

            // Rôle
            $table->string('CustomerCode')->nullable();
            $table->string('RoleOfCustomer')->nullable();

            // Retail (Individual)
            $table->string('PresentSurname')->nullable();
            $table->string('FirstName')->nullable();
            $table->string('FullName')->nullable();
            $table->string('MothersMaidenName')->nullable();
            $table->string('ClassificationOfIndividual')->nullable();
            $table->string('Gender')->nullable();
            $table->date('DateOfBirth')->nullable();
            $table->string('CountryOfBirth')->nullable();
            $table->string('PlaceOfBirth')->nullable();
            $table->string('MaritalStatus')->nullable();
            $table->string('SocialStatus')->nullable();
            $table->string('Residency')->nullable();
            $table->string('Nationality')->nullable();
            $table->string('Employment')->nullable();
            $table->string('Education')->nullable();
            $table->string('PhoneNumber')->nullable();
            $table->string('ProfessionalCategory')->nullable();
            $table->string('PaiementIncident')->nullable();
            $table->string('NegativeStatusOfIndividual')->nullable();

            $table->string('IDDocumentNumber')->nullable();
            $table->date('IDDocumentIssueDate')->nullable();
            $table->date('IDDocumentExpirationDate')->nullable();
            $table->string('IDDocumentIssuerCountry')->nullable();
            $table->string('IDDocumentIssueAuthority')->nullable();

            $table->string('PassportNumber')->nullable();
            $table->date('PassportIssueDate')->nullable();
            $table->date('PassportExpirationDate')->nullable();
            $table->string('PassportIssuerCountry')->nullable();

            $table->string('AddressLine')->nullable();
            $table->string('MobilePhone')->nullable();
            $table->string('FixedLine')->nullable();

            // Corporate (Company)
            $table->string('CompanyName')->nullable();
            $table->string('TradeName')->nullable();
            $table->string('Sigle')->nullable();
            $table->string('EconomicStatus')->nullable();
            $table->string('AnnualSales')->nullable();
            $table->string('LegalForm')->nullable();
            $table->string('BusinessStatus')->nullable();
            $table->date('EstablishmentDate')->nullable();
            $table->string('IndustrySector')->nullable();
            $table->string('RegistrationNumber')->nullable();
            $table->string('RegistrationNumberIssuerCountry')->nullable();
            $table->string('TaxNumber')->nullable();
            $table->string('TaxNumberIssuerCountry')->nullable();

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('xml_contracts');
    }
};
