<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminNodeAccessConfig extends \Google\Model
{
  
  public $loginUser;

  
  public function setLoginUser($loginUser)
  {
    $this->loginUser = $loginUser;
  }
  
  public function getLoginUser()
  {
    return $this->loginUser;
  }
}


class_alias(BareMetalAdminNodeAccessConfig::class, 'Google_Service_GKEOnPrem_BareMetalAdminNodeAccessConfig');
