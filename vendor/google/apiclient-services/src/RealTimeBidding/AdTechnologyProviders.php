<?php


namespace Google\Service\RealTimeBidding;

class AdTechnologyProviders extends \Google\Collection
{
  protected $collection_key = 'unidentifiedProviderDomains';
  
  public $detectedGvlIds;
  
  public $detectedProviderIds;
  
  public $unidentifiedProviderDomains;

  
  public function setDetectedGvlIds($detectedGvlIds)
  {
    $this->detectedGvlIds = $detectedGvlIds;
  }
  
  public function getDetectedGvlIds()
  {
    return $this->detectedGvlIds;
  }
  
  public function setDetectedProviderIds($detectedProviderIds)
  {
    $this->detectedProviderIds = $detectedProviderIds;
  }
  
  public function getDetectedProviderIds()
  {
    return $this->detectedProviderIds;
  }
  
  public function setUnidentifiedProviderDomains($unidentifiedProviderDomains)
  {
    $this->unidentifiedProviderDomains = $unidentifiedProviderDomains;
  }
  
  public function getUnidentifiedProviderDomains()
  {
    return $this->unidentifiedProviderDomains;
  }
}


class_alias(AdTechnologyProviders::class, 'Google_Service_RealTimeBidding_AdTechnologyProviders');
