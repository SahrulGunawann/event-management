<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1AndroidAppInfo extends \Google\Collection
{
  protected $collection_key = 'permissions';
  protected $permissionsType = GoogleChromeManagementV1AndroidAppPermission::class;
  protected $permissionsDataType = 'array';

  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
}


class_alias(GoogleChromeManagementV1AndroidAppInfo::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1AndroidAppInfo');
