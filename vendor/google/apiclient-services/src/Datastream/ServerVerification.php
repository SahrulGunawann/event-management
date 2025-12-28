<?php


namespace Google\Service\Datastream;

class ServerVerification extends \Google\Model
{
  
  public $caCertificate;
  
  public $serverCertificateHostname;

  
  public function setCaCertificate($caCertificate)
  {
    $this->caCertificate = $caCertificate;
  }
  
  public function getCaCertificate()
  {
    return $this->caCertificate;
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


class_alias(ServerVerification::class, 'Google_Service_Datastream_ServerVerification');
