<?php


namespace Google\Service\Sasportal;

class SasPortalTestPermissionsResponse extends \Google\Collection
{
  protected $collection_key = 'permissions';
  
  public $permissions;

  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
}


class_alias(SasPortalTestPermissionsResponse::class, 'Google_Service_Sasportal_SasPortalTestPermissionsResponse');
