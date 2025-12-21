<?php


namespace Google\Service\Backupdr;

class InitializeServiceRequest extends \Google\Model
{
  protected $cloudSqlInstanceInitializationConfigType = CloudSqlInstanceInitializationConfig::class;
  protected $cloudSqlInstanceInitializationConfigDataType = '';
  
  public $requestId;
  
  public $resourceType;

  
  public function setCloudSqlInstanceInitializationConfig(CloudSqlInstanceInitializationConfig $cloudSqlInstanceInitializationConfig)
  {
    $this->cloudSqlInstanceInitializationConfig = $cloudSqlInstanceInitializationConfig;
  }
  
  public function getCloudSqlInstanceInitializationConfig()
  {
    return $this->cloudSqlInstanceInitializationConfig;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
}


class_alias(InitializeServiceRequest::class, 'Google_Service_Backupdr_InitializeServiceRequest');
