<?php


namespace Google\Service\ManagedKafka;

class TlsConfig extends \Google\Model
{
  
  public $sslPrincipalMappingRules;
  protected $trustConfigType = TrustConfig::class;
  protected $trustConfigDataType = '';

  
  public function setSslPrincipalMappingRules($sslPrincipalMappingRules)
  {
    $this->sslPrincipalMappingRules = $sslPrincipalMappingRules;
  }
  
  public function getSslPrincipalMappingRules()
  {
    return $this->sslPrincipalMappingRules;
  }
  
  public function setTrustConfig(TrustConfig $trustConfig)
  {
    $this->trustConfig = $trustConfig;
  }
  
  public function getTrustConfig()
  {
    return $this->trustConfig;
  }
}


class_alias(TlsConfig::class, 'Google_Service_ManagedKafka_TlsConfig');
