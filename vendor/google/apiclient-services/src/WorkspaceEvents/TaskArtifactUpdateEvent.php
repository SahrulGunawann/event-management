<?php


namespace Google\Service\WorkspaceEvents;

class TaskArtifactUpdateEvent extends \Google\Model
{
  
  public $append;
  protected $artifactType = Artifact::class;
  protected $artifactDataType = '';
  
  public $contextId;
  
  public $lastChunk;
  
  public $metadata;
  
  public $taskId;

  
  public function setAppend($append)
  {
    $this->append = $append;
  }
  
  public function getAppend()
  {
    return $this->append;
  }
  
  public function setArtifact(Artifact $artifact)
  {
    $this->artifact = $artifact;
  }
  
  public function getArtifact()
  {
    return $this->artifact;
  }
  
  public function setContextId($contextId)
  {
    $this->contextId = $contextId;
  }
  
  public function getContextId()
  {
    return $this->contextId;
  }
  
  public function setLastChunk($lastChunk)
  {
    $this->lastChunk = $lastChunk;
  }
  
  public function getLastChunk()
  {
    return $this->lastChunk;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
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


class_alias(TaskArtifactUpdateEvent::class, 'Google_Service_WorkspaceEvents_TaskArtifactUpdateEvent');
