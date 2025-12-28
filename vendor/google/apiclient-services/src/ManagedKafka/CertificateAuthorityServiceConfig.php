<?php


namespace Google\Service\ManagedKafka;

class CertificateAuthorityServiceConfig extends \Google\Model
{
  
  public $caPool;

  
  public function setCaPool($caPool)
  {
    $this->caPool = $caPool;
  }
  
  public function getCaPool()
  {
    return $this->caPool;
  }
}


class_alias(CertificateAuthorityServiceConfig::class, 'Google_Service_ManagedKafka_CertificateAuthorityServiceConfig');
