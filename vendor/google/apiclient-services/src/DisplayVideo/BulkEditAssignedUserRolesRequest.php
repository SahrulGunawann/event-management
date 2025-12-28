<?php


namespace Google\Service\DisplayVideo;

class BulkEditAssignedUserRolesRequest extends \Google\Collection
{
  protected $collection_key = 'deletedAssignedUserRoles';
  protected $createdAssignedUserRolesType = AssignedUserRole::class;
  protected $createdAssignedUserRolesDataType = 'array';
  
  public $deletedAssignedUserRoles;

  
  public function setCreatedAssignedUserRoles($createdAssignedUserRoles)
  {
    $this->createdAssignedUserRoles = $createdAssignedUserRoles;
  }
  
  public function getCreatedAssignedUserRoles()
  {
    return $this->createdAssignedUserRoles;
  }
  
  public function setDeletedAssignedUserRoles($deletedAssignedUserRoles)
  {
    $this->deletedAssignedUserRoles = $deletedAssignedUserRoles;
  }
  
  public function getDeletedAssignedUserRoles()
  {
    return $this->deletedAssignedUserRoles;
  }
}


class_alias(BulkEditAssignedUserRolesRequest::class, 'Google_Service_DisplayVideo_BulkEditAssignedUserRolesRequest');
