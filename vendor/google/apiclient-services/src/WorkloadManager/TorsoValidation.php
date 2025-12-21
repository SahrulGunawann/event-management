<?php


namespace Google\Service\WorkloadManager;

class TorsoValidation extends \Google\Model
{
  
  public const WORKLOAD_TYPE_WORKLOAD_TYPE_UNSPECIFIED = 'WORKLOAD_TYPE_UNSPECIFIED';
  
  public const WORKLOAD_TYPE_MYSQL = 'MYSQL';
  
  public const WORKLOAD_TYPE_ORACLE = 'ORACLE';
  
  public const WORKLOAD_TYPE_REDIS = 'REDIS';
  
  public $agentVersion;
  
  public $instanceName;
  
  public $projectId;
  
  public $validationDetails;
  
  public $workloadType;

  
  public function setAgentVersion($agentVersion)
  {
    $this->agentVersion = $agentVersion;
  }
  
  public function getAgentVersion()
  {
    return $this->agentVersion;
  }
  
  public function setInstanceName($instanceName)
  {
    $this->instanceName = $instanceName;
  }
  
  public function getInstanceName()
  {
    return $this->instanceName;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setValidationDetails($validationDetails)
  {
    $this->validationDetails = $validationDetails;
  }
  
  public function getValidationDetails()
  {
    return $this->validationDetails;
  }
  
  public function setWorkloadType($workloadType)
  {
    $this->workloadType = $workloadType;
  }
  
  public function getWorkloadType()
  {
    return $this->workloadType;
  }
}


class_alias(TorsoValidation::class, 'Google_Service_WorkloadManager_TorsoValidation');
