<?php


namespace Google\Service\CloudIdentity;

class ModifyMembershipRolesRequest extends \Google\Collection
{
  protected $collection_key = 'updateRolesParams';
  protected $addRolesType = MembershipRole::class;
  protected $addRolesDataType = 'array';
  
  public $removeRoles;
  protected $updateRolesParamsType = UpdateMembershipRolesParams::class;
  protected $updateRolesParamsDataType = 'array';

  
  public function setAddRoles($addRoles)
  {
    $this->addRoles = $addRoles;
  }
  
  public function getAddRoles()
  {
    return $this->addRoles;
  }
  
  public function setRemoveRoles($removeRoles)
  {
    $this->removeRoles = $removeRoles;
  }
  
  public function getRemoveRoles()
  {
    return $this->removeRoles;
  }
  
  public function setUpdateRolesParams($updateRolesParams)
  {
    $this->updateRolesParams = $updateRolesParams;
  }
  
  public function getUpdateRolesParams()
  {
    return $this->updateRolesParams;
  }
}


class_alias(ModifyMembershipRolesRequest::class, 'Google_Service_CloudIdentity_ModifyMembershipRolesRequest');
