<?php


namespace Google\Service\CloudIdentity;

class IsInvitableUserResponse extends \Google\Model
{
  
  public $isInvitableUser;

  
  public function setIsInvitableUser($isInvitableUser)
  {
    $this->isInvitableUser = $isInvitableUser;
  }
  
  public function getIsInvitableUser()
  {
    return $this->isInvitableUser;
  }
}


class_alias(IsInvitableUserResponse::class, 'Google_Service_CloudIdentity_IsInvitableUserResponse');
