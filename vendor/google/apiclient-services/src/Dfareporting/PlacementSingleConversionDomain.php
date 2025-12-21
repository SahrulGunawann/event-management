<?php


namespace Google\Service\Dfareporting;

class PlacementSingleConversionDomain extends \Google\Model
{
  
  public $conversionDomainId;
  
  public $conversionDomainValue;

  
  public function setConversionDomainId($conversionDomainId)
  {
    $this->conversionDomainId = $conversionDomainId;
  }
  
  public function getConversionDomainId()
  {
    return $this->conversionDomainId;
  }
  
  public function setConversionDomainValue($conversionDomainValue)
  {
    $this->conversionDomainValue = $conversionDomainValue;
  }
  
  public function getConversionDomainValue()
  {
    return $this->conversionDomainValue;
  }
}


class_alias(PlacementSingleConversionDomain::class, 'Google_Service_Dfareporting_PlacementSingleConversionDomain');
