<?php


namespace Google\Service\BackupforGKE;

class RestoreChannel extends \Google\Model
{
  
  public $createTime;
  
  public $description;
  
  public $destinationProject;
  
  public $destinationProjectId;
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $uid;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDestinationProject($destinationProject)
  {
    $this->destinationProject = $destinationProject;
  }
  
  public function getDestinationProject()
  {
    return $this->destinationProject;
  }
  
  public function setDestinationProjectId($destinationProjectId)
  {
    $this->destinationProjectId = $destinationProjectId;
  }
  
  public function getDestinationProjectId()
  {
    return $this->destinationProjectId;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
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


class_alias(RestoreChannel::class, 'Google_Service_BackupforGKE_RestoreChannel');
