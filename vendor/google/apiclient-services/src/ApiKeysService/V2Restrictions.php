<?php


namespace Google\Service\ApiKeysService;

class V2Restrictions extends \Google\Collection
{
  protected $collection_key = 'apiTargets';
  protected $androidKeyRestrictionsType = V2AndroidKeyRestrictions::class;
  protected $androidKeyRestrictionsDataType = '';
  protected $apiTargetsType = V2ApiTarget::class;
  protected $apiTargetsDataType = 'array';
  protected $browserKeyRestrictionsType = V2BrowserKeyRestrictions::class;
  protected $browserKeyRestrictionsDataType = '';
  protected $iosKeyRestrictionsType = V2IosKeyRestrictions::class;
  protected $iosKeyRestrictionsDataType = '';
  protected $serverKeyRestrictionsType = V2ServerKeyRestrictions::class;
  protected $serverKeyRestrictionsDataType = '';

  
  public function setAndroidKeyRestrictions(V2AndroidKeyRestrictions $androidKeyRestrictions)
  {
    $this->androidKeyRestrictions = $androidKeyRestrictions;
  }
  
  public function getAndroidKeyRestrictions()
  {
    return $this->androidKeyRestrictions;
  }
  
  public function setApiTargets($apiTargets)
  {
    $this->apiTargets = $apiTargets;
  }
  
  public function getApiTargets()
  {
    return $this->apiTargets;
  }
  
  public function setBrowserKeyRestrictions(V2BrowserKeyRestrictions $browserKeyRestrictions)
  {
    $this->browserKeyRestrictions = $browserKeyRestrictions;
  }
  
  public function getBrowserKeyRestrictions()
  {
    return $this->browserKeyRestrictions;
  }
  
  public function setIosKeyRestrictions(V2IosKeyRestrictions $iosKeyRestrictions)
  {
    $this->iosKeyRestrictions = $iosKeyRestrictions;
  }
  
  public function getIosKeyRestrictions()
  {
    return $this->iosKeyRestrictions;
  }
  
  public function setServerKeyRestrictions(V2ServerKeyRestrictions $serverKeyRestrictions)
  {
    $this->serverKeyRestrictions = $serverKeyRestrictions;
  }
  
  public function getServerKeyRestrictions()
  {
    return $this->serverKeyRestrictions;
  }
}


class_alias(V2Restrictions::class, 'Google_Service_ApiKeysService_V2Restrictions');
