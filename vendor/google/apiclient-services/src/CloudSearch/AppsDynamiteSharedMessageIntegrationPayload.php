<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedMessageIntegrationPayload extends \Google\Model
{
  
  public $projectNumber;
  protected $tasksMessageIntegrationPayloadType = AppsDynamiteSharedTasksMessageIntegrationPayload::class;
  protected $tasksMessageIntegrationPayloadDataType = '';
  
  public $type;

  
  public function setProjectNumber($projectNumber)
  {
    $this->projectNumber = $projectNumber;
  }
  
  public function getProjectNumber()
  {
    return $this->projectNumber;
  }
  
  public function setTasksMessageIntegrationPayload(AppsDynamiteSharedTasksMessageIntegrationPayload $tasksMessageIntegrationPayload)
  {
    $this->tasksMessageIntegrationPayload = $tasksMessageIntegrationPayload;
  }
  
  public function getTasksMessageIntegrationPayload()
  {
    return $this->tasksMessageIntegrationPayload;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(AppsDynamiteSharedMessageIntegrationPayload::class, 'Google_Service_CloudSearch_AppsDynamiteSharedMessageIntegrationPayload');
