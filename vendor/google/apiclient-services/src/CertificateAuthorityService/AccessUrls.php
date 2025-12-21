<?php


namespace Google\Service\CertificateAuthorityService;

class AccessUrls extends \Google\Collection
{
  protected $collection_key = 'crlAccessUrls';
  
  public $caCertificateAccessUrl;
  
  public $crlAccessUrls;

  
  public function setCaCertificateAccessUrl($caCertificateAccessUrl)
  {
    $this->caCertificateAccessUrl = $caCertificateAccessUrl;
  }
  
  public function getCaCertificateAccessUrl()
  {
    return $this->caCertificateAccessUrl;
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


class_alias(AccessUrls::class, 'Google_Service_CertificateAuthorityService_AccessUrls');
