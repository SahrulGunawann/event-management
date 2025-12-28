<?php


namespace Google\Service\DriveActivity;

class PermissionChange extends \Google\Collection
{
  protected $collection_key = 'removedPermissions';
  protected $addedPermissionsType = Permission::class;
  protected $addedPermissionsDataType = 'array';
  protected $removedPermissionsType = Permission::class;
  protected $removedPermissionsDataType = 'array';

  
  public function setAddedPermissions($addedPermissions)
  {
    $this->addedPermissions = $addedPermissions;
  }
  
  public function getAddedPermissions()
  {
    return $this->addedPermissions;
  }
  
  public function setRemovedPermissions($removedPermissions)
  {
    $this->removedPermissions = $removedPermissions;
  }
  
  public function getRemovedPermissions()
  {
    return $this->removedPermissions;
  }
}


class_alias(PermissionChange::class, 'Google_Service_DriveActivity_PermissionChange');
