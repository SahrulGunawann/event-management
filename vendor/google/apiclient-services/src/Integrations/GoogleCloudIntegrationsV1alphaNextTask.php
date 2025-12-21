<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaNextTask extends \Google\Model
{
  
  public $condition;
  
  public $description;
  
  public $displayName;
  
  public $taskConfigId;
  
  public $taskId;

  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setTaskConfigId($taskConfigId)
  {
    $this->taskConfigId = $taskConfigId;
  }
  
  public function getTaskConfigId()
  {
    return $this->taskConfigId;
  }
  
  public function setTaskId($taskId)
  {
    $this->taskId = $taskId;
  }
  
  public function getTaskId()
  {
    return $this->taskId;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaNextTask::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaNextTask');
