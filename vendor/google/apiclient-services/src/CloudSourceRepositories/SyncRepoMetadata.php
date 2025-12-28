<?php


namespace Google\Service\CloudSourceRepositories;

class SyncRepoMetadata extends \Google\Model
{
  
  public $name;
  
  public $startTime;
  
  public $statusMessage;
  
  public $updateTime;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setStatusMessage($statusMessage)
  {
    $this->statusMessage = $statusMessage;
  }
  
  public function getStatusMessage()
  {
    return $this->statusMessage;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(SyncRepoMetadata::class, 'Google_Service_CloudSourceRepositories_SyncRepoMetadata');
