<?php


namespace Google\Service\GKEHub;

class ConfigManagementInstallError extends \Google\Model
{
  
  public $errorMessage;

  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
}


class_alias(ConfigManagementInstallError::class, 'Google_Service_GKEHub_ConfigManagementInstallError');
