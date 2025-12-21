<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminStorageConfig extends \Google\Model
{
  protected $lvpNodeMountsConfigType = BareMetalLvpConfig::class;
  protected $lvpNodeMountsConfigDataType = '';
  protected $lvpShareConfigType = BareMetalLvpShareConfig::class;
  protected $lvpShareConfigDataType = '';

  
  public function setLvpNodeMountsConfig(BareMetalLvpConfig $lvpNodeMountsConfig)
  {
    $this->lvpNodeMountsConfig = $lvpNodeMountsConfig;
  }
  
  public function getLvpNodeMountsConfig()
  {
    return $this->lvpNodeMountsConfig;
  }
  
  public function setLvpShareConfig(BareMetalLvpShareConfig $lvpShareConfig)
  {
    $this->lvpShareConfig = $lvpShareConfig;
  }
  
  public function getLvpShareConfig()
  {
    return $this->lvpShareConfig;
  }
}


class_alias(BareMetalAdminStorageConfig::class, 'Google_Service_GKEOnPrem_BareMetalAdminStorageConfig');
