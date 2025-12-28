<?php


namespace Google\Service\CertificateAuthorityService;

class UserDefinedAccessUrls extends \Google\Collection
{
  protected $collection_key = 'crlAccessUrls';
  
  public $aiaIssuingCertificateUrls;
  
  public $crlAccessUrls;

  
  public function setAiaIssuingCertificateUrls($aiaIssuingCertificateUrls)
  {
    $this->aiaIssuingCertificateUrls = $aiaIssuingCertificateUrls;
  }
  
  public function getAiaIssuingCertificateUrls()
  {
    return $this->aiaIssuingCertificateUrls;
  }
  
  public function setCrlAccessUrls($crlAccessUrls)
  {
    $this->crlAccessUrls = $crlAccessUrls;
  }
  
  public function getCrlAccessUrls()
  {
    return $this->crlAccessUrls;
  }
}


class_alias(UserDefinedAccessUrls::class, 'Google_Service_CertificateAuthorityService_UserDefinedAccessUrls');
