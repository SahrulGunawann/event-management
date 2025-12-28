<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class DomainJoinMachineRequest extends \Google\Model
{
  
  public $force;
  
  public $ouName;
  
  public $vmIdToken;

  
  public function setForce($force)
  {
    $this->force = $force;
  }
  
  public function getForce()
  {
    return $this->force;
  }
  
  public function setOuName($ouName)
  {
    $this->ouName = $ouName;
  }
  
  public function getOuName()
  {
    return $this->ouName;
  }
  
  public function setVmIdToken($vmIdToken)
  {
    $this->vmIdToken = $vmIdToken;
  }
  
  public function getVmIdToken()
  {
    return $this->vmIdToken;
  }
}


class_alias(DomainJoinMachineRequest::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_DomainJoinMachineRequest');
