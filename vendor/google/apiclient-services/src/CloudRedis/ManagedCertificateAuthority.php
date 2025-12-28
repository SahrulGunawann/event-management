<?php


namespace Google\Service\CloudRedis;

class ManagedCertificateAuthority extends \Google\Collection
{
  protected $collection_key = 'caCerts';
  protected $caCertsType = CertChain::class;
  protected $caCertsDataType = 'array';

  
  public function setCaCerts($caCerts)
  {
    $this->caCerts = $caCerts;
  }
  
  public function getCaCerts()
  {
    return $this->caCerts;
  }
}


class_alias(ManagedCertificateAuthority::class, 'Google_Service_CloudRedis_ManagedCertificateAuthority');
