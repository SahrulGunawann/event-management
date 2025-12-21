<?php


namespace Google\Service\GKEHub;

class ConfigManagementSyncError extends \Google\Collection
{
  protected $collection_key = 'errorResources';
  
  public $code;
  
  public $errorMessage;
  protected $errorResourcesType = ConfigManagementErrorResource::class;
  protected $errorResourcesDataType = 'array';

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setErrorResources($errorResources)
  {
    $this->errorResources = $errorResources;
  }
  
  public function getErrorResources()
  {
    return $this->errorResources;
  }
}


class_alias(ConfigManagementSyncError::class, 'Google_Service_GKEHub_ConfigManagementSyncError');
