<?php


namespace Google\Service\GKEHub;

class IdentityServiceIdentityServiceOptions extends \Google\Model
{
  protected $diagnosticInterfaceType = IdentityServiceDiagnosticInterface::class;
  protected $diagnosticInterfaceDataType = '';
  
  public $sessionDuration;

  
  public function setDiagnosticInterface(IdentityServiceDiagnosticInterface $diagnosticInterface)
  {
    $this->diagnosticInterface = $diagnosticInterface;
  }
  
  public function getDiagnosticInterface()
  {
    return $this->diagnosticInterface;
  }
  
  public function setSessionDuration($sessionDuration)
  {
    $this->sessionDuration = $sessionDuration;
  }
  
  public function getSessionDuration()
  {
    return $this->sessionDuration;
  }
}


class_alias(IdentityServiceIdentityServiceOptions::class, 'Google_Service_GKEHub_IdentityServiceIdentityServiceOptions');
