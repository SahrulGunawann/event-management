<?php


namespace Google\Service\WorkloadManager;

class AgentStatusIAMPermission extends \Google\Model
{
  
  public const GRANTED_UNSPECIFIED_STATE = 'UNSPECIFIED_STATE';
  
  public const GRANTED_SUCCESS_STATE = 'SUCCESS_STATE';
  
  public const GRANTED_FAILURE_STATE = 'FAILURE_STATE';
  
  public const GRANTED_ERROR_STATE = 'ERROR_STATE';
  
  public $granted;
  
  public $name;

  
  public function setGranted($granted)
  {
    $this->granted = $granted;
  }
  
  public function getGranted()
  {
    return $this->granted;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(AgentStatusIAMPermission::class, 'Google_Service_WorkloadManager_AgentStatusIAMPermission');
