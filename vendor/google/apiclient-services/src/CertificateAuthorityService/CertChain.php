<?php


namespace Google\Service\CertificateAuthorityService;

class CertChain extends \Google\Collection
{
  protected $collection_key = 'certificates';
  
  public $certificates;

  
  public function setCertificates($certificates)
  {
    $this->certificates = $certificates;
  }
  
  public function getCertificates()
  {
    return $this->certificates;
  }
}


class_alias(CertChain::class, 'Google_Service_CertificateAuthorityService_CertChain');
