<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2IamBinding extends \Google\Model
{
  
  public const ACTION_ACTION_UNSPECIFIED = 'ACTION_UNSPECIFIED';
  
  public const ACTION_ADD = 'ADD';
  
  public const ACTION_REMOVE = 'REMOVE';
  
  public $action;
  
  public $member;
  
  public $role;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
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


class_alias(GoogleCloudSecuritycenterV2IamBinding::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2IamBinding');
