<?php


namespace Google\Service\ServiceConsumerManagement;

class PolicyBinding extends \Google\Collection
{
  protected $collection_key = 'members';
  
  public $members;
  
  public $role;

  
  public function setMembers($members)
  {
    $this->members = $members;
  }
  
  public function getMembers()
  {
    return $this->members;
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


class_alias(PolicyBinding::class, 'Google_Service_ServiceConsumerManagement_PolicyBinding');
