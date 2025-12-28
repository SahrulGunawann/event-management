<?php


namespace Google\Service\GKEHub;

class IdentityServiceDiagnosticInterface extends \Google\Model
{
  
  public $enabled;
  
  public $expirationTime;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setExpirationTime($expirationTime)
  {
    $this->expirationTime = $expirationTime;
  }
  
  public function getExpirationTime()
  {
    return $this->expirationTime;
  }
}


class_alias(IdentityServiceDiagnosticInterface::class, 'Google_Service_GKEHub_IdentityServiceDiagnosticInterface');
