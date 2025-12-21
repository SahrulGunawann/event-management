<?php


namespace Google\Service\CloudLifeSciences;

class Event extends \Google\Model
{
  protected $containerKilledType = ContainerKilledEvent::class;
  protected $containerKilledDataType = '';
  protected $containerStartedType = ContainerStartedEvent::class;
  protected $containerStartedDataType = '';
  protected $containerStoppedType = ContainerStoppedEvent::class;
  protected $containerStoppedDataType = '';
  protected $delayedType = DelayedEvent::class;
  protected $delayedDataType = '';
  
  public $description;
  protected $failedType = FailedEvent::class;
  protected $failedDataType = '';
  protected $pullStartedType = PullStartedEvent::class;
  protected $pullStartedDataType = '';
  protected $pullStoppedType = PullStoppedEvent::class;
  protected $pullStoppedDataType = '';
  
  public $timestamp;
  protected $unexpectedExitStatusType = UnexpectedExitStatusEvent::class;
  protected $unexpectedExitStatusDataType = '';
  protected $workerAssignedType = WorkerAssignedEvent::class;
  protected $workerAssignedDataType = '';
  protected $workerReleasedType = WorkerReleasedEvent::class;
  protected $workerReleasedDataType = '';

  
  public function setContainerKilled(ContainerKilledEvent $containerKilled)
  {
    $this->containerKilled = $containerKilled;
  }
  
  public function getContainerKilled()
  {
    return $this->containerKilled;
  }
  
  public function setContainerStarted(ContainerStartedEvent $containerStarted)
  {
    $this->containerStarted = $containerStarted;
  }
  
  public function getContainerStarted()
  {
    return $this->containerStarted;
  }
  
  public function setContainerStopped(ContainerStoppedEvent $containerStopped)
  {
    $this->containerStopped = $containerStopped;
  }
  
  public function getContainerStopped()
  {
    return $this->containerStopped;
  }
  
  public function setDelayed(DelayedEvent $delayed)
  {
    $this->delayed = $delayed;
  }
  
  public function getDelayed()
  {
    return $this->delayed;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFailed(FailedEvent $failed)
  {
    $this->failed = $failed;
  }
  
  public function getFailed()
  {
    return $this->failed;
  }
  
  public function setPullStarted(PullStartedEvent $pullStarted)
  {
    $this->pullStarted = $pullStarted;
  }
  
  public function getPullStarted()
  {
    return $this->pullStarted;
  }
  
  public function setPullStopped(PullStoppedEvent $pullStopped)
  {
    $this->pullStopped = $pullStopped;
  }
  
  public function getPullStopped()
  {
    return $this->pullStopped;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
  
  public function setUnexpectedExitStatus(UnexpectedExitStatusEvent $unexpectedExitStatus)
  {
    $this->unexpectedExitStatus = $unexpectedExitStatus;
  }
  
  public function getUnexpectedExitStatus()
  {
    return $this->unexpectedExitStatus;
  }
  
  public function setWorkerAssigned(WorkerAssignedEvent $workerAssigned)
  {
    $this->workerAssigned = $workerAssigned;
  }
  
  public function getWorkerAssigned()
  {
    return $this->workerAssigned;
  }
  
  public function setWorkerReleased(WorkerReleasedEvent $workerReleased)
  {
    $this->workerReleased = $workerReleased;
  }
  
  public function getWorkerReleased()
  {
    return $this->workerReleased;
  }
}


class_alias(Event::class, 'Google_Service_CloudLifeSciences_Event');
