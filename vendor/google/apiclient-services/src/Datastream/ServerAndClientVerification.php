<?php


namespace Google\Service\Datastream;

class ServerAndClientVerification extends \Google\Model
{
  
  public $caCertificate;
  
  public $clientCertificate;
  
  public $clientKey;
  
  public $serverCertificateHostname;

  
  public function setCaCertificate($caCertificate)
  {
    $this->caCertificate = $caCertificate;
  }
  
  public function getCaCertificate()
  {
    return $this->caCertificate;
  }
  
  public function setClientCertificate($clientCertificate)
  {
    $this->clientCertificate = $clientCertificate;
  }
  
  public function getClientCertificate()
  {
    return $this->clientCertificate;
  }
  
  public function setClientKey($clientKey)
  {
    $this->clientKey = $clientKey;
  }
  
  public function getClientKey()
  {
    return $this->clientKey;
  }
  
  public function setServerCertificateHostname($serverCertificateHostname)
  {
    $this->serverCertificateHostname = $serverCertificateHostname;
  }
  
  public function getServerCertificateHostname()
  {
    return $this->serverCertificateHostname;
  }
}


class_alias(ServerAndClientVerification::class, 'Google_Service_Datastream_ServerAndClientVerification');
