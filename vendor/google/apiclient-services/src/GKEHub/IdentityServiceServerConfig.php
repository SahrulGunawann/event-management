<?php


namespace Google\Service\GKEHub;

class IdentityServiceServerConfig extends \Google\Model
{
  
  public $certificateAuthorityData;
  
  public $connectionType;
  
  public $host;

  
  public function setCertificateAuthorityData($certificateAuthorityData)
  {
    $this->certificateAuthorityData = $certificateAuthorityData;
  }
  
  public function getCertificateAuthorityData()
  {
    return $this->certificateAuthorityData;
  }
  
  public function setConnectionType($connectionType)
  {
    $this->connectionType = $connectionType;
  }
  
  public function getConnectionType()
  {
    return $this->connectionType;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
}


class_alias(IdentityServiceServerConfig::class, 'Google_Service_GKEHub_IdentityServiceServerConfig');
