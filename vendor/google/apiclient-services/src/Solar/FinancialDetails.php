<?php


namespace Google\Service\Solar;

class FinancialDetails extends \Google\Model
{
  protected $costOfElectricityWithoutSolarType = Money::class;
  protected $costOfElectricityWithoutSolarDataType = '';
  protected $federalIncentiveType = Money::class;
  protected $federalIncentiveDataType = '';
  
  public $initialAcKwhPerYear;
  protected $lifetimeSrecTotalType = Money::class;
  protected $lifetimeSrecTotalDataType = '';
  
  public $netMeteringAllowed;
  
  public $percentageExportedToGrid;
  protected $remainingLifetimeUtilityBillType = Money::class;
  protected $remainingLifetimeUtilityBillDataType = '';
  
  public $solarPercentage;
  protected $stateIncentiveType = Money::class;
  protected $stateIncentiveDataType = '';
  protected $utilityIncentiveType = Money::class;
  protected $utilityIncentiveDataType = '';

  
  public function setCostOfElectricityWithoutSolar(Money $costOfElectricityWithoutSolar)
  {
    $this->costOfElectricityWithoutSolar = $costOfElectricityWithoutSolar;
  }
  
  public function getCostOfElectricityWithoutSolar()
  {
    return $this->costOfElectricityWithoutSolar;
  }
  
  public function setFederalIncentive(Money $federalIncentive)
  {
    $this->federalIncentive = $federalIncentive;
  }
  
  public function getFederalIncentive()
  {
    return $this->federalIncentive;
  }
  
  public function setInitialAcKwhPerYear($initialAcKwhPerYear)
  {
    $this->initialAcKwhPerYear = $initialAcKwhPerYear;
  }
  
  public function getInitialAcKwhPerYear()
  {
    return $this->initialAcKwhPerYear;
  }
  
  public function setLifetimeSrecTotal(Money $lifetimeSrecTotal)
  {
    $this->lifetimeSrecTotal = $lifetimeSrecTotal;
  }
  
  public function getLifetimeSrecTotal()
  {
    return $this->lifetimeSrecTotal;
  }
  
  public function setNetMeteringAllowed($netMeteringAllowed)
  {
    $this->netMeteringAllowed = $netMeteringAllowed;
  }
  
  public function getNetMeteringAllowed()
  {
    return $this->netMeteringAllowed;
  }
  
  public function setPercentageExportedToGrid($percentageExportedToGrid)
  {
    $this->percentageExportedToGrid = $percentageExportedToGrid;
  }
  
  public function getPercentageExportedToGrid()
  {
    return $this->percentageExportedToGrid;
  }
  
  public function setRemainingLifetimeUtilityBill(Money $remainingLifetimeUtilityBill)
  {
    $this->remainingLifetimeUtilityBill = $remainingLifetimeUtilityBill;
  }
  
  public function getRemainingLifetimeUtilityBill()
  {
    return $this->remainingLifetimeUtilityBill;
  }
  
  public function setSolarPercentage($solarPercentage)
  {
    $this->solarPercentage = $solarPercentage;
  }
  
  public function getSolarPercentage()
  {
    return $this->solarPercentage;
  }
  
  public function setStateIncentive(Money $stateIncentive)
  {
    $this->stateIncentive = $stateIncentive;
  }
  
  public function getStateIncentive()
  {
    return $this->stateIncentive;
  }
  
  public function setUtilityIncentive(Money $utilityIncentive)
  {
    $this->utilityIncentive = $utilityIncentive;
  }
  
  public function getUtilityIncentive()
  {
    return $this->utilityIncentive;
  }
}


class_alias(FinancialDetails::class, 'Google_Service_Solar_FinancialDetails');
