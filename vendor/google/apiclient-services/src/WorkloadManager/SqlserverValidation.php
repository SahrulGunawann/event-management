<?php


namespace Google\Service\WorkloadManager;

class SqlserverValidation extends \Google\Collection
{
  protected $collection_key = 'validationDetails';
  
  public $agentVersion;
  
  public $instance;
  
  public $projectId;
  protected $validationDetailsType = SqlserverValidationValidationDetail::class;
  protected $validationDetailsDataType = 'array';

  
  public function setAgentVersion($agentVersion)
  {
    $this->agentVersion = $agentVersion;
  }
  
  public function getAgentVersion()
  {
    return $this->agentVersion;
  }
  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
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
}


class_alias(SqlserverValidation::class, 'Google_Service_WorkloadManager_SqlserverValidation');
