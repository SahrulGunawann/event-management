<?php


namespace Google\Service\WorkspaceEvents;

class Task extends \Google\Collection
{
  protected $collection_key = 'history';
  protected $artifactsType = Artifact::class;
  protected $artifactsDataType = 'array';
  
  public $contextId;
  protected $historyType = Message::class;
  protected $historyDataType = 'array';
  
  public $id;
  
  public $metadata;
  protected $statusType = TaskStatus::class;
  protected $statusDataType = '';

  
  public function setArtifacts($artifacts)
  {
    $this->artifacts = $artifacts;
  }
  
  public function getArtifacts()
  {
    return $this->artifacts;
  }
  
  public function setContextId($contextId)
  {
    $this->contextId = $contextId;
  }
  
  public function getContextId()
  {
    return $this->contextId;
  }
  
  public function setHistory($history)
  {
    $this->history = $history;
  }
  
  public function getHistory()
  {
    return $this->history;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setStatus(TaskStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(Task::class, 'Google_Service_WorkspaceEvents_Task');
