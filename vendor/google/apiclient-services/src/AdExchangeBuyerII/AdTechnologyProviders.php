<?php


namespace Google\Service\AdExchangeBuyerII;

class AdTechnologyProviders extends \Google\Collection
{
  protected $collection_key = 'detectedProviderIds';
  
  public $detectedProviderIds;
  
  public $hasUnidentifiedProvider;

  
  public function setDetectedProviderIds($detectedProviderIds)
  {
    $this->detectedProviderIds = $detectedProviderIds;
  }
  
  public function getDetectedProviderIds()
  {
    return $this->detectedProviderIds;
  }
  
  public function setHasUnidentifiedProvider($hasUnidentifiedProvider)
  {
    $this->hasUnidentifiedProvider = $hasUnidentifiedProvider;
  }
  
  public function getHasUnidentifiedProvider()
  {
    return $this->hasUnidentifiedProvider;
  }
}


class_alias(AdTechnologyProviders::class, 'Google_Service_AdExchangeBuyerII_AdTechnologyProviders');
