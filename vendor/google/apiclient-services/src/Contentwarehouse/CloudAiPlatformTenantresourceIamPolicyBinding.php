<?php


namespace Google\Service\Contentwarehouse;

class CloudAiPlatformTenantresourceIamPolicyBinding extends \Google\Collection
{
  public const RESOURCE_TYPE_RESOURCE_TYPE_UNSPECIFIED = 'RESOURCE_TYPE_UNSPECIFIED';
  
  public const RESOURCE_TYPE_PROJECT = 'PROJECT';
  
  public const RESOURCE_TYPE_SERVICE_ACCOUNT = 'SERVICE_ACCOUNT';
  
  public const RESOURCE_TYPE_GCS_BUCKET = 'GCS_BUCKET';
  
  public const RESOURCE_TYPE_SERVICE_CONSUMER = 'SERVICE_CONSUMER';
  
  public const RESOURCE_TYPE_AR_REPO = 'AR_REPO';
  protected $collection_key = 'members';
  
  public $members;
  
  public $resource;
  
  public $resourceType;
  
  public $role;

  
  public function setMembers($members)
  {
    $this->members = $members;
  }
  
  public function getMembers()
  {
    return $this->members;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
}


class_alias(CloudAiPlatformTenantresourceIamPolicyBinding::class, 'Google_Service_Contentwarehouse_CloudAiPlatformTenantresourceIamPolicyBinding');
