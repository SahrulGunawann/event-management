<?php


namespace Google\Service\Iam;

class PermissionDelta extends \Google\Collection
{
  protected $collection_key = 'removedPermissions';
  
  public $addedPermissions;
  
  public $removedPermissions;

  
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


class_alias(PermissionDelta::class, 'Google_Service_Iam_PermissionDelta');
