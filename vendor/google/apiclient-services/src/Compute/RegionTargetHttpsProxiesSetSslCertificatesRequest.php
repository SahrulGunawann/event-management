<?php


namespace Google\Service\Compute;

class RegionTargetHttpsProxiesSetSslCertificatesRequest extends \Google\Collection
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


class_alias(RegionTargetHttpsProxiesSetSslCertificatesRequest::class, 'Google_Service_Compute_RegionTargetHttpsProxiesSetSslCertificatesRequest');
