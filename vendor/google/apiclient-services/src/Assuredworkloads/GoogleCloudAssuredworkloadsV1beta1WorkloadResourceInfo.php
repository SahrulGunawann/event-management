<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1beta1WorkloadResourceInfo extends \Google\Model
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


class_alias(GoogleCloudAssuredworkloadsV1beta1WorkloadResourceInfo::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1beta1WorkloadResourceInfo');
