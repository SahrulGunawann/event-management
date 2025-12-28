<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaIdpConfig extends \Google\Model
{
  
  public const IDP_TYPE_IDP_TYPE_UNSPECIFIED = 'IDP_TYPE_UNSPECIFIED';
  
  public const IDP_TYPE_GSUITE = 'GSUITE';
  
  public const IDP_TYPE_THIRD_PARTY = 'THIRD_PARTY';
  protected $externalIdpConfigType = GoogleCloudDiscoveryengineV1alphaIdpConfigExternalIdpConfig::class;
  protected $externalIdpConfigDataType = '';
  
  public $idpType;

  
  public function setExternalIdpConfig(GoogleCloudDiscoveryengineV1alphaIdpConfigExternalIdpConfig $externalIdpConfig)
  {
    $this->externalIdpConfig = $externalIdpConfig;
  }
  
  public function getExternalIdpConfig()
  {
    return $this->externalIdpConfig;
  }
  
  public function setIdpType($idpType)
  {
    $this->idpType = $idpType;
  }
  
  public function getIdpType()
  {
    return $this->idpType;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaIdpConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaIdpConfig');
