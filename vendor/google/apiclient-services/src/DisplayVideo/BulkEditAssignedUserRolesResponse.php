<?php


namespace Google\Service\DisplayVideo;

class BulkEditAssignedUserRolesResponse extends \Google\Collection
{
  protected $collection_key = 'createdAssignedUserRoles';
  protected $createdAssignedUserRolesType = AssignedUserRole::class;
  protected $createdAssignedUserRolesDataType = 'array';

  
  public function setCreatedAssignedUserRoles($createdAssignedUserRoles)
  {
    $this->createdAssignedUserRoles = $createdAssignedUserRoles;
  }
  
  public function getCreatedAssignedUserRoles()
  {
    return $this->createdAssignedUserRoles;
  }
}


class_alias(BulkEditAssignedUserRolesResponse::class, 'Google_Service_DisplayVideo_BulkEditAssignedUserRolesResponse');
