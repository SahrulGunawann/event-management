<?php


namespace Google\Service\CertificateAuthorityService;

class FetchCaCertsResponse extends \Google\Collection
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


class_alias(FetchCaCertsResponse::class, 'Google_Service_CertificateAuthorityService_FetchCaCertsResponse');
