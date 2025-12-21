<?php


namespace Google\Service\Monitoring;

class ResourceGroup extends \Google\Model
{
  
  public const RESOURCE_TYPE_RESOURCE_TYPE_UNSPECIFIED = 'RESOURCE_TYPE_UNSPECIFIED';
  
  public const RESOURCE_TYPE_INSTANCE = 'INSTANCE';
  
  public const RESOURCE_TYPE_AWS_ELB_LOAD_BALANCER = 'AWS_ELB_LOAD_BALANCER';
  
  public $groupId;
  
  public $resourceType;

  
  public function setGroupId($groupId)
  {
    $this->groupId = $groupId;
  }
  
  public function getGroupId()
  {
    return $this->groupId;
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


class_alias(ResourceGroup::class, 'Google_Service_Monitoring_ResourceGroup');
