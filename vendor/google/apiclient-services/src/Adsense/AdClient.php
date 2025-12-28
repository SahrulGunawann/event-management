<?php


namespace Google\Service\Adsense;

class AdClient extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_READY = 'READY';
  
  public const STATE_GETTING_READY = 'GETTING_READY';
  
  public const STATE_REQUIRES_REVIEW = 'REQUIRES_REVIEW';
  
  public $name;
  
  public $productCode;
  
  public $reportingDimensionId;
  
  public $state;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProductCode($productCode)
  {
    $this->productCode = $productCode;
  }
  
  public function getProductCode()
  {
    return $this->productCode;
  }
  
  public function setReportingDimensionId($reportingDimensionId)
  {
    $this->reportingDimensionId = $reportingDimensionId;
  }
  
  public function getReportingDimensionId()
  {
    return $this->reportingDimensionId;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(AdClient::class, 'Google_Service_Adsense_AdClient');
