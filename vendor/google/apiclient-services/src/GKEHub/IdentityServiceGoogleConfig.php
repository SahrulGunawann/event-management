<?php


namespace Google\Service\GKEHub;

class IdentityServiceGoogleConfig extends \Google\Model
{
  
  public $disable;

  
  public function setDisable($disable)
  {
    $this->disable = $disable;
  }
  
  public function getDisable()
  {
    return $this->disable;
  }
}


class_alias(IdentityServiceGoogleConfig::class, 'Google_Service_GKEHub_IdentityServiceGoogleConfig');
