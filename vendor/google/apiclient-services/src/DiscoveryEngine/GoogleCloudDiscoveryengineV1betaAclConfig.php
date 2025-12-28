<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaAclConfig extends \Google\Model
{
  protected $idpConfigType = GoogleCloudDiscoveryengineV1betaIdpConfig::class;
  protected $idpConfigDataType = '';
  
  public $name;

  
  public function setIdpConfig(GoogleCloudDiscoveryengineV1betaIdpConfig $idpConfig)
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


class_alias(GoogleCloudDiscoveryengineV1betaAclConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaAclConfig');
