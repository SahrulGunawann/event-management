<?php


namespace Google\Service\ServiceNetworking;

class PolicyBinding extends \Google\Model
{
  
  public $member;
  
  public $role;

  
  public function setMember($member)
  {
    $this->member = $member;
  }
  
  public function getMember()
  {
    return $this->member;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
}


class_alias(PolicyBinding::class, 'Google_Service_ServiceNetworking_PolicyBinding');
