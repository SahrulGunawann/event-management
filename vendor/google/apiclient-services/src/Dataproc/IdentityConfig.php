<?php


namespace Google\Service\Dataproc;

class IdentityConfig extends \Google\Model
{
  
  public $userServiceAccountMapping;

  
  public function setUserServiceAccountMapping($userServiceAccountMapping)
  {
    $this->userServiceAccountMapping = $userServiceAccountMapping;
  }
  
  public function getUserServiceAccountMapping()
  {
    return $this->userServiceAccountMapping;
  }
}


class_alias(IdentityConfig::class, 'Google_Service_Dataproc_IdentityConfig');
