<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaErrorCatcherConfig extends \Google\Collection
{
  protected $collection_key = 'startErrorTasks';
  
  public $description;
  
  public $errorCatcherId;
  
  public $errorCatcherNumber;
  
  public $label;
  protected $positionType = GoogleCloudIntegrationsV1alphaCoordinate::class;
  protected $positionDataType = '';
  protected $startErrorTasksType = GoogleCloudIntegrationsV1alphaNextTask::class;
  protected $startErrorTasksDataType = 'array';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setErrorCatcherId($errorCatcherId)
  {
    $this->errorCatcherId = $errorCatcherId;
  }
  
  public function getErrorCatcherId()
  {
    return $this->errorCatcherId;
  }
  
  public function setErrorCatcherNumber($errorCatcherNumber)
  {
    $this->errorCatcherNumber = $errorCatcherNumber;
  }
  
  public function getErrorCatcherNumber()
  {
    return $this->errorCatcherNumber;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setPosition(GoogleCloudIntegrationsV1alphaCoordinate $position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
  
  public function setStartErrorTasks($startErrorTasks)
  {
    $this->startErrorTasks = $startErrorTasks;
  }
  
  public function getStartErrorTasks()
  {
    return $this->startErrorTasks;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaErrorCatcherConfig::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaErrorCatcherConfig');
