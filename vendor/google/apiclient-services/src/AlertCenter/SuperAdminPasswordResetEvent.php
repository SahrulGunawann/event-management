<?php


namespace Google\Service\AlertCenter;

class SuperAdminPasswordResetEvent extends \Google\Model
{
  
  public $userEmail;

  
  public function setUserEmail($userEmail)
  {
    $this->userEmail = $userEmail;
  }
  
  public function getUserEmail()
  {
    return $this->userEmail;
  }
}


class_alias(SuperAdminPasswordResetEvent::class, 'Google_Service_AlertCenter_SuperAdminPasswordResetEvent');
