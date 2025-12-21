<?php


namespace Google\Service\CertificateAuthorityService;

class SubordinateConfigChain extends \Google\Collection
{
  protected $collection_key = 'pemCertificates';
  
  public $pemCertificates;

  
  public function setPemCertificates($pemCertificates)
  {
    $this->pemCertificates = $pemCertificates;
  }
  
  public function getPemCertificates()
  {
    return $this->pemCertificates;
  }
}


class_alias(SubordinateConfigChain::class, 'Google_Service_CertificateAuthorityService_SubordinateConfigChain');
