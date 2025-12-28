<?php


namespace Google\Service\GKEOnPrem;

class BareMetalLvpShareConfig extends \Google\Model
{
  protected $lvpConfigType = BareMetalLvpConfig::class;
  protected $lvpConfigDataType = '';
  
  public $sharedPathPvCount;

  
  public function setLvpConfig(BareMetalLvpConfig $lvpConfig)
  {
    $this->lvpConfig = $lvpConfig;
  }
  
  public function getLvpConfig()
  {
    return $this->lvpConfig;
  }
  
  public function setSharedPathPvCount($sharedPathPvCount)
  {
    $this->sharedPathPvCount = $sharedPathPvCount;
  }
  
  public function getSharedPathPvCount()
  {
    return $this->sharedPathPvCount;
  }
}


class_alias(BareMetalLvpShareConfig::class, 'Google_Service_GKEOnPrem_BareMetalLvpShareConfig');
