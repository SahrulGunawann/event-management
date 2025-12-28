<?php


namespace Google\Service\CloudIdentity;

class UpdateMembershipRolesParams extends \Google\Model
{
  
  public $fieldMask;
  protected $membershipRoleType = MembershipRole::class;
  protected $membershipRoleDataType = '';

  
  public function setFieldMask($fieldMask)
  {
    $this->fieldMask = $fieldMask;
  }
  
  public function getFieldMask()
  {
    return $this->fieldMask;
  }
  
  public function setMembershipRole(MembershipRole $membershipRole)
  {
    $this->membershipRole = $membershipRole;
  }
  
  public function getMembershipRole()
  {
    return $this->membershipRole;
  }
}


class_alias(UpdateMembershipRolesParams::class, 'Google_Service_CloudIdentity_UpdateMembershipRolesParams');
