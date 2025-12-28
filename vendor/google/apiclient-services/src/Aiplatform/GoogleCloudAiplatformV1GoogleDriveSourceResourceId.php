<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GoogleDriveSourceResourceId extends \Google\Model
{
  
  public const RESOURCE_TYPE_RESOURCE_TYPE_UNSPECIFIED = 'RESOURCE_TYPE_UNSPECIFIED';
  
  public const RESOURCE_TYPE_RESOURCE_TYPE_FILE = 'RESOURCE_TYPE_FILE';
  
  public const RESOURCE_TYPE_RESOURCE_TYPE_FOLDER = 'RESOURCE_TYPE_FOLDER';
  
  public $resourceId;
  
  public $resourceType;

  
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


class_alias(GoogleCloudAiplatformV1GoogleDriveSourceResourceId::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GoogleDriveSourceResourceId');
