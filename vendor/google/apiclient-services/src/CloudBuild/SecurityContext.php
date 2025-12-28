<?php


namespace Google\Service\CloudBuild;

class SecurityContext extends \Google\Model
{
  
  public $allowPrivilegeEscalation;
  
  public $privileged;
  
  public $runAsGroup;
  
  public $runAsNonRoot;
  
  public $runAsUser;

  
  public function setAllowPrivilegeEscalation($allowPrivilegeEscalation)
  {
    $this->allowPrivilegeEscalation = $allowPrivilegeEscalation;
  }
  
  public function getAllowPrivilegeEscalation()
  {
    return $this->allowPrivilegeEscalation;
  }
  
  public function setPrivileged($privileged)
  {
    $this->privileged = $privileged;
  }
  
  public function getPrivileged()
  {
    return $this->privileged;
  }
  
  public function setRunAsGroup($runAsGroup)
  {
    $this->runAsGroup = $runAsGroup;
  }
  
  public function getRunAsGroup()
  {
    return $this->runAsGroup;
  }
  
  public function setRunAsNonRoot($runAsNonRoot)
  {
    $this->runAsNonRoot = $runAsNonRoot;
  }
  
  public function getRunAsNonRoot()
  {
    return $this->runAsNonRoot;
  }
  
  public function setRunAsUser($runAsUser)
  {
    $this->runAsUser = $runAsUser;
  }
  
  public function getRunAsUser()
  {
    return $this->runAsUser;
  }
}


class_alias(SecurityContext::class, 'Google_Service_CloudBuild_SecurityContext');
