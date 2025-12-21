<?php


namespace Google\Service\SASPortalTesting;

class SasPortalTestPermissionsRequest extends \Google\Collection
{
  protected $collection_key = 'permissions';
  
  public $permissions;
  
  public $resource;

  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(SasPortalTestPermissionsRequest::class, 'Google_Service_SASPortalTesting_SasPortalTestPermissionsRequest');
