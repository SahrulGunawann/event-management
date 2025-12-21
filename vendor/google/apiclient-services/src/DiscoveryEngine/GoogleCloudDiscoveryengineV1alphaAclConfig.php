<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAclConfig extends \Google\Model
{
  protected $idpConfigType = GoogleCloudDiscoveryengineV1alphaIdpConfig::class;
  protected $idpConfigDataType = '';
  
  public $name;

  
  public function setIdpConfig(GoogleCloudDiscoveryengineV1alphaIdpConfig $idpConfig)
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


class_alias(GoogleCloudDiscoveryengineV1alphaAclConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAclConfig');
