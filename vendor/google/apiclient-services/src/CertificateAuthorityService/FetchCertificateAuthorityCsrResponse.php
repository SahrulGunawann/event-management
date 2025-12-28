<?php


namespace Google\Service\CertificateAuthorityService;

class FetchCertificateAuthorityCsrResponse extends \Google\Model
{
  
  public $pemCsr;

  
  public function setPemCsr($pemCsr)
  {
    $this->pemCsr = $pemCsr;
  }
  
  public function getPemCsr()
  {
    return $this->pemCsr;
  }
}


class_alias(FetchCertificateAuthorityCsrResponse::class, 'Google_Service_CertificateAuthorityService_FetchCertificateAuthorityCsrResponse');
