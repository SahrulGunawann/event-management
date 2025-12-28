<?php


namespace Google\Service\GKEOnPrem;

class Authorization extends \Google\Collection
{
  protected $collection_key = 'adminUsers';
  protected $adminUsersType = ClusterUser::class;
  protected $adminUsersDataType = 'array';

  
  public function setAdminUsers($adminUsers)
  {
    $this->adminUsers = $adminUsers;
  }
  
  public function getAdminUsers()
  {
    return $this->adminUsers;
  }
}


class_alias(Authorization::class, 'Google_Service_GKEOnPrem_Authorization');
