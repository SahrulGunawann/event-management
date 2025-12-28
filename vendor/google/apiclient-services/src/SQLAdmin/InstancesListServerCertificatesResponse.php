<?php


namespace Google\Service\SQLAdmin;

class InstancesListServerCertificatesResponse extends \Google\Collection
{
  protected $collection_key = 'serverCerts';
  
  public $activeVersion;
  protected $caCertsType = SslCert::class;
  protected $caCertsDataType = 'array';
  
  public $kind;
  protected $serverCertsType = SslCert::class;
  protected $serverCertsDataType = 'array';

  
  public function setActiveVersion($activeVersion)
  {
    $this->activeVersion = $activeVersion;
  }
  
  public function getActiveVersion()
  {
    return $this->activeVersion;
  }
  
  public function setCaCerts($caCerts)
  {
    $this->caCerts = $caCerts;
  }
  
  public function getCaCerts()
  {
    return $this->caCerts;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setServerCerts($serverCerts)
  {
    $this->serverCerts = $serverCerts;
  }
  
  public function getServerCerts()
  {
    return $this->serverCerts;
  }
}


class_alias(InstancesListServerCertificatesResponse::class, 'Google_Service_SQLAdmin_InstancesListServerCertificatesResponse');
