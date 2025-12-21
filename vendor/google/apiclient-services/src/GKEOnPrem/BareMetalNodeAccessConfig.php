<?php


namespace Google\Service\GKEOnPrem;

class BareMetalNodeAccessConfig extends \Google\Model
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


class_alias(BareMetalNodeAccessConfig::class, 'Google_Service_GKEOnPrem_BareMetalNodeAccessConfig');
