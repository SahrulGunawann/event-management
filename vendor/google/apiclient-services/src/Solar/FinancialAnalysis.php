<?php


namespace Google\Service\Solar;

class FinancialAnalysis extends \Google\Model
{
  
  public $averageKwhPerMonth;
  protected $cashPurchaseSavingsType = CashPurchaseSavings::class;
  protected $cashPurchaseSavingsDataType = '';
  
  public $defaultBill;
  protected $financedPurchaseSavingsType = FinancedPurchaseSavings::class;
  protected $financedPurchaseSavingsDataType = '';
  protected $financialDetailsType = FinancialDetails::class;
  protected $financialDetailsDataType = '';
  protected $leasingSavingsType = LeasingSavings::class;
  protected $leasingSavingsDataType = '';
  protected $monthlyBillType = Money::class;
  protected $monthlyBillDataType = '';
  
  public $panelConfigIndex;

  
  public function setAverageKwhPerMonth($averageKwhPerMonth)
  {
    $this->averageKwhPerMonth = $averageKwhPerMonth;
  }
  
  public function getAverageKwhPerMonth()
  {
    return $this->averageKwhPerMonth;
  }
  
  public function setCashPurchaseSavings(CashPurchaseSavings $cashPurchaseSavings)
  {
    $this->cashPurchaseSavings = $cashPurchaseSavings;
  }
  
  public function getCashPurchaseSavings()
  {
    return $this->cashPurchaseSavings;
  }
  
  public function setDefaultBill($defaultBill)
  {
    $this->defaultBill = $defaultBill;
  }
  
  public function getDefaultBill()
  {
    return $this->defaultBill;
  }
  
  public function setFinancedPurchaseSavings(FinancedPurchaseSavings $financedPurchaseSavings)
  {
    $this->financedPurchaseSavings = $financedPurchaseSavings;
  }
  
  public function getFinancedPurchaseSavings()
  {
    return $this->financedPurchaseSavings;
  }
  
  public function setFinancialDetails(FinancialDetails $financialDetails)
  {
    $this->financialDetails = $financialDetails;
  }
  
  public function getFinancialDetails()
  {
    return $this->financialDetails;
  }
  
  public function setLeasingSavings(LeasingSavings $leasingSavings)
  {
    $this->leasingSavings = $leasingSavings;
  }
  
  public function getLeasingSavings()
  {
    return $this->leasingSavings;
  }
  
  public function setMonthlyBill(Money $monthlyBill)
  {
    $this->monthlyBill = $monthlyBill;
  }
  
  public function getMonthlyBill()
  {
    return $this->monthlyBill;
  }
  
  public function setPanelConfigIndex($panelConfigIndex)
  {
    $this->panelConfigIndex = $panelConfigIndex;
  }
  
  public function getPanelConfigIndex()
  {
    return $this->panelConfigIndex;
  }
}


class_alias(FinancialAnalysis::class, 'Google_Service_Solar_FinancialAnalysis');
