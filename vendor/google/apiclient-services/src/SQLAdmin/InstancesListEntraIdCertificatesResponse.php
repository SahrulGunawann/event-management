<?php


namespace Google\Service\SQLAdmin;

class InstancesListEntraIdCertificatesResponse extends \Google\Collection
{
  protected $collection_key = 'certs';
  
  public $activeVersion;
  protected $certsType = SslCert::class;
  protected $certsDataType = 'array';
  
  public $kind;

  
  public function setActiveVersion($activeVersion)
  {
    $this->activeVersion = $activeVersion;
  }
  
  public function getActiveVersion()
  {
    return $this->activeVersion;
  }
  
  public function setCerts($certs)
  {
    $this->certs = $certs;
  }
  
  public function getCerts()
  {
    return $this->certs;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(InstancesListEntraIdCertificatesResponse::class, 'Google_Service_SQLAdmin_InstancesListEntraIdCertificatesResponse');
