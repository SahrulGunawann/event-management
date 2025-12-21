<?php


namespace Google\Service\SQLAdmin;

class GenerateEphemeralCertResponse extends \Google\Model
{
  protected $ephemeralCertType = SslCert::class;
  protected $ephemeralCertDataType = '';

  
  public function setEphemeralCert(SslCert $ephemeralCert)
  {
    $this->ephemeralCert = $ephemeralCert;
  }
  
  public function getEphemeralCert()
  {
    return $this->ephemeralCert;
  }
}


class_alias(GenerateEphemeralCertResponse::class, 'Google_Service_SQLAdmin_GenerateEphemeralCertResponse');
