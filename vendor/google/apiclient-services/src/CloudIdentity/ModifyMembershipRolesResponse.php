<?php


namespace Google\Service\CloudIdentity;

class ModifyMembershipRolesResponse extends \Google\Model
{
  protected $membershipType = Membership::class;
  protected $membershipDataType = '';

  
  public function setMembership(Membership $membership)
  {
    $this->membership = $membership;
  }
  
  public function getMembership()
  {
    return $this->membership;
  }
}


class_alias(ModifyMembershipRolesResponse::class, 'Google_Service_CloudIdentity_ModifyMembershipRolesResponse');
