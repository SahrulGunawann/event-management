<?php


namespace Google\Service\CloudSearch;

class AclInfo extends \Google\Model
{
  
  public $groupsCount;
  
  public $scope;
  
  public $usersCount;

  
  public function setGroupsCount($groupsCount)
  {
    $this->groupsCount = $groupsCount;
  }
  
  public function getGroupsCount()
  {
    return $this->groupsCount;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setUsersCount($usersCount)
  {
    $this->usersCount = $usersCount;
  }
  
  public function getUsersCount()
  {
    return $this->usersCount;
  }
}


class_alias(AclInfo::class, 'Google_Service_CloudSearch_AclInfo');
