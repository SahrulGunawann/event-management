<?php


namespace Google\Service\GKEHub;

class ConfigManagementConfigSyncError extends \Google\Model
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


class_alias(ConfigManagementConfigSyncError::class, 'Google_Service_GKEHub_ConfigManagementConfigSyncError');
