<?php


namespace Google\Service\Compute;

class TargetHttpsProxiesSetSslCertificatesRequest extends \Google\Collection
{
  protected $collection_key = 'sslCertificates';
  
  public $sslCertificates;

  
  public function setSslCertificates($sslCertificates)
  {
    $this->sslCertificates = $sslCertificates;
  }
  
  public function getSslCertificates()
  {
    return $this->sslCertificates;
  }
}


class_alias(TargetHttpsProxiesSetSslCertificatesRequest::class, 'Google_Service_Compute_TargetHttpsProxiesSetSslCertificatesRequest');
