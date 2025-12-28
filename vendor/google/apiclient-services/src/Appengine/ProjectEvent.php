<?php


namespace Google\Service\Appengine;

class ProjectEvent extends \Google\Model
{
  public const PHASE_CONTAINER_EVENT_PHASE_UNSPECIFIED = 'CONTAINER_EVENT_PHASE_UNSPECIFIED';
  public const PHASE_BEFORE_RESOURCE_HANDLING = 'BEFORE_RESOURCE_HANDLING';
  public const PHASE_AFTER_RESOURCE_HANDLING = 'AFTER_RESOURCE_HANDLING';
  
  public $eventId;
  
  public $phase;
  protected $projectMetadataType = ProjectsMetadata::class;
  protected $projectMetadataDataType = '';
  protected $stateType = ContainerState::class;
  protected $stateDataType = '';

  
  public function setEventId($eventId)
  {
    $this->eventId = $eventId;
  }
  
  public function getEventId()
  {
    return $this->eventId;
  }
  
  public function setPhase($phase)
  {
    $this->phase = $phase;
  }
  
  public function getPhase()
  {
    return $this->phase;
  }
  
  public function setProjectMetadata(ProjectsMetadata $projectMetadata)
  {
    $this->projectMetadata = $projectMetadata;
  }
  
  public function getProjectMetadata()
  {
    return $this->projectMetadata;
  }
  
  public function setState(ContainerState $state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(ProjectEvent::class, 'Google_Service_Appengine_ProjectEvent');
