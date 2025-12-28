<?php


namespace Google\Service\SASPortalTesting;

class SasPortalAssignment extends \Google\Collection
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


class_alias(SasPortalAssignment::class, 'Google_Service_SASPortalTesting_SasPortalAssignment');
