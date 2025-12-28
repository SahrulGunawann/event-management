<?php


namespace Google\Service\ManagedKafka;

class TrustConfig extends \Google\Collection
{
  protected $collection_key = 'casConfigs';
  protected $casConfigsType = CertificateAuthorityServiceConfig::class;
  protected $casConfigsDataType = 'array';

  
  public function setCasConfigs($casConfigs)
  {
    $this->casConfigs = $casConfigs;
  }
  
  public function getCasConfigs()
  {
    return $this->casConfigs;
  }
}


class_alias(TrustConfig::class, 'Google_Service_ManagedKafka_TrustConfig');
