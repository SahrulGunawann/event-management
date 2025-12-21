<?php


namespace Google\Service\Cloudbilling;

class PricingExpression extends \Google\Collection
{
  protected $collection_key = 'tieredRates';
  
  public $baseUnit;
  
  public $baseUnitConversionFactor;
  
  public $baseUnitDescription;
  
  public $displayQuantity;
  protected $tieredRatesType = TierRate::class;
  protected $tieredRatesDataType = 'array';
  
  public $usageUnit;
  
  public $usageUnitDescription;

  
  public function setBaseUnit($baseUnit)
  {
    $this->baseUnit = $baseUnit;
  }
  
  public function getBaseUnit()
  {
    return $this->baseUnit;
  }
  public function setBaseUnitConversionFactor($baseUnitConversionFactor)
  {
    $this->baseUnitConversionFactor = $baseUnitConversionFactor;
  }
  public function getBaseUnitConversionFactor()
  {
    return $this->baseUnitConversionFactor;
  }
  
  public function setBaseUnitDescription($baseUnitDescription)
  {
    $this->baseUnitDescription = $baseUnitDescription;
  }
  
  public function getBaseUnitDescription()
  {
    return $this->baseUnitDescription;
  }
  public function setDisplayQuantity($displayQuantity)
  {
    $this->displayQuantity = $displayQuantity;
  }
  public function getDisplayQuantity()
  {
    return $this->displayQuantity;
  }
  
  public function setTieredRates($tieredRates)
  {
    $this->tieredRates = $tieredRates;
  }
  
  public function getTieredRates()
  {
    return $this->tieredRates;
  }
  
  public function setUsageUnit($usageUnit)
  {
    $this->usageUnit = $usageUnit;
  }
  
  public function getUsageUnit()
  {
    return $this->usageUnit;
  }
  
  public function setUsageUnitDescription($usageUnitDescription)
  {
    $this->usageUnitDescription = $usageUnitDescription;
  }
  
  public function getUsageUnitDescription()
  {
    return $this->usageUnitDescription;
  }
}


class_alias(PricingExpression::class, 'Google_Service_Cloudbilling_PricingExpression');
