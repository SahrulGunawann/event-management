<?php


namespace Google\Service\CloudResourceManager;

class CreateProjectMetadata extends \Google\Model
{
  
  public $createTime;
  
  public $gettable;
  
  public $ready;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setGettable($gettable)
  {
    $this->gettable = $gettable;
  }
  
  public function getGettable()
  {
    return $this->gettable;
  }
  
  public function setReady($ready)
  {
    $this->ready = $ready;
  }
  
  public function getReady()
  {
    return $this->ready;
  }
}


class_alias(CreateProjectMetadata::class, 'Google_Service_CloudResourceManager_CreateProjectMetadata');
