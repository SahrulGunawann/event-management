<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1WorkloadResourceSettings extends \Google\Model
{
  
  public const RESOURCE_TYPE_RESOURCE_TYPE_UNSPECIFIED = 'RESOURCE_TYPE_UNSPECIFIED';
  
  public const RESOURCE_TYPE_CONSUMER_PROJECT = 'CONSUMER_PROJECT';
  
  public const RESOURCE_TYPE_CONSUMER_FOLDER = 'CONSUMER_FOLDER';
  
  public const RESOURCE_TYPE_ENCRYPTION_KEYS_PROJECT = 'ENCRYPTION_KEYS_PROJECT';
  
  public const RESOURCE_TYPE_KEYRING = 'KEYRING';
  
  public $displayName;
  
  public $resourceId;
  
  public $resourceType;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setResourceId($resourceId)
  {
    $this->resourceId = $resourceId;
  }
  
  public function getResourceId()
  {
    return $this->resourceId;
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


class_alias(GoogleCloudAssuredworkloadsV1WorkloadResourceSettings::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1WorkloadResourceSettings');
