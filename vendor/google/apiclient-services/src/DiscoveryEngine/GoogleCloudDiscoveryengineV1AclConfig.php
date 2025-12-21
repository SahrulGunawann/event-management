<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AclConfig extends \Google\Model
{
  protected $idpConfigType = GoogleCloudDiscoveryengineV1IdpConfig::class;
  protected $idpConfigDataType = '';
  
  public $name;

  
  public function setIdpConfig(GoogleCloudDiscoveryengineV1IdpConfig $idpConfig)
  {
    $this->idpConfig = $idpConfig;
  }
  
  public function getIdpConfig()
  {
    return $this->idpConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AclConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AclConfig');
