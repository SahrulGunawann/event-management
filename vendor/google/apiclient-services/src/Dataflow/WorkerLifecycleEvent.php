<?php


namespace Google\Service\Dataflow;

class WorkerLifecycleEvent extends \Google\Model
{
  
  public const EVENT_UNKNOWN_EVENT = 'UNKNOWN_EVENT';
  
  public const EVENT_OS_START = 'OS_START';
  
  public const EVENT_CONTAINER_START = 'CONTAINER_START';
  
  public const EVENT_NETWORK_UP = 'NETWORK_UP';
  
  public const EVENT_STAGING_FILES_DOWNLOAD_START = 'STAGING_FILES_DOWNLOAD_START';
  
  public const EVENT_STAGING_FILES_DOWNLOAD_FINISH = 'STAGING_FILES_DOWNLOAD_FINISH';
  
  public const EVENT_SDK_INSTALL_START = 'SDK_INSTALL_START';
  
  public const EVENT_SDK_INSTALL_FINISH = 'SDK_INSTALL_FINISH';
  
  public $containerStartTime;
  
  public $event;
  
  public $metadata;

  
  public function setContainerStartTime($containerStartTime)
  {
    $this->containerStartTime = $containerStartTime;
  }
  
  public function getContainerStartTime()
  {
    return $this->containerStartTime;
  }
  
  public function setEvent($event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(WorkerLifecycleEvent::class, 'Google_Service_Dataflow_WorkerLifecycleEvent');
