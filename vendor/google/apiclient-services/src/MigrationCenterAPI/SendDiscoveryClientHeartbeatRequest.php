<?php


namespace Google\Service\MigrationCenterAPI;

class SendDiscoveryClientHeartbeatRequest extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = Status::class;
  protected $errorsDataType = 'array';
  
  public $version;

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(SendDiscoveryClientHeartbeatRequest::class, 'Google_Service_MigrationCenterAPI_SendDiscoveryClientHeartbeatRequest');
