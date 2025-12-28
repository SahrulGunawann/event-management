<?php


namespace Google\Service\WorkloadManager;

class Insight extends \Google\Model
{
  protected $agentStatusType = AgentStatus::class;
  protected $agentStatusDataType = '';
  
  public $instanceId;
  protected $openShiftValidationType = OpenShiftValidation::class;
  protected $openShiftValidationDataType = '';
  protected $sapDiscoveryType = SapDiscovery::class;
  protected $sapDiscoveryDataType = '';
  protected $sapValidationType = SapValidation::class;
  protected $sapValidationDataType = '';
  
  public $sentTime;
  protected $sqlserverValidationType = SqlserverValidation::class;
  protected $sqlserverValidationDataType = '';
  protected $torsoValidationType = TorsoValidation::class;
  protected $torsoValidationDataType = '';

  
  public function setAgentStatus(AgentStatus $agentStatus)
  {
    $this->agentStatus = $agentStatus;
  }
  
  public function getAgentStatus()
  {
    return $this->agentStatus;
  }
  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
  }
  
  public function setOpenShiftValidation(OpenShiftValidation $openShiftValidation)
  {
    $this->openShiftValidation = $openShiftValidation;
  }
  
  public function getOpenShiftValidation()
  {
    return $this->openShiftValidation;
  }
  
  public function setSapDiscovery(SapDiscovery $sapDiscovery)
  {
    $this->sapDiscovery = $sapDiscovery;
  }
  
  public function getSapDiscovery()
  {
    return $this->sapDiscovery;
  }
  
  public function setSapValidation(SapValidation $sapValidation)
  {
    $this->sapValidation = $sapValidation;
  }
  
  public function getSapValidation()
  {
    return $this->sapValidation;
  }
  
  public function setSentTime($sentTime)
  {
    $this->sentTime = $sentTime;
  }
  
  public function getSentTime()
  {
    return $this->sentTime;
  }
  
  public function setSqlserverValidation(SqlserverValidation $sqlserverValidation)
  {
    $this->sqlserverValidation = $sqlserverValidation;
  }
  
  public function getSqlserverValidation()
  {
    return $this->sqlserverValidation;
  }
  
  public function setTorsoValidation(TorsoValidation $torsoValidation)
  {
    $this->torsoValidation = $torsoValidation;
  }
  
  public function getTorsoValidation()
  {
    return $this->torsoValidation;
  }
}


class_alias(Insight::class, 'Google_Service_WorkloadManager_Insight');
