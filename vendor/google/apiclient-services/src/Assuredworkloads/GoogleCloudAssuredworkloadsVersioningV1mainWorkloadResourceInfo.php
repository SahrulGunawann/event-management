<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsVersioningV1mainWorkloadResourceInfo extends \Google\Model
{
  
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


class_alias(GoogleCloudAssuredworkloadsVersioningV1mainWorkloadResourceInfo::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsVersioningV1mainWorkloadResourceInfo');
