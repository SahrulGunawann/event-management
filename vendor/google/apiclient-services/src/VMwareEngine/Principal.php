<?php


namespace Google\Service\VMwareEngine;

class Principal extends \Google\Model
{
  
  public $serviceAccount;
  
  public $user;

  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setUser($user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(Principal::class, 'Google_Service_VMwareEngine_Principal');
