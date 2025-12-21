<?php


namespace Google\Service\GKEOnPrem;

class ClusterUser extends \Google\Model
{
  
  public $username;

  
  public function setUsername($username)
  {
    $this->username = $username;
  }
  
  public function getUsername()
  {
    return $this->username;
  }
}


class_alias(ClusterUser::class, 'Google_Service_GKEOnPrem_ClusterUser');
