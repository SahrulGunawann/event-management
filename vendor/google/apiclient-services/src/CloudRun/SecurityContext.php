<?php


namespace Google\Service\CloudRun;

class SecurityContext extends \Google\Model
{
  
  public $runAsUser;

  
  public function setRunAsUser($runAsUser)
  {
    $this->runAsUser = $runAsUser;
  }
  
  public function getRunAsUser()
  {
    return $this->runAsUser;
  }
}


class_alias(SecurityContext::class, 'Google_Service_CloudRun_SecurityContext');
