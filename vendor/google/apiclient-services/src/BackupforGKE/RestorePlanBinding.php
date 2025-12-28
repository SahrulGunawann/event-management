<?php


namespace Google\Service\BackupforGKE;

class RestorePlanBinding extends \Google\Model
{
  
  public $backupPlan;
  
  public $createTime;
  
  public $etag;
  
  public $name;
  
  public $restorePlan;
  
  public $uid;
  
  public $updateTime;

  
  public function setBackupPlan($backupPlan)
  {
    $this->backupPlan = $backupPlan;
  }
  
  public function getBackupPlan()
  {
    return $this->backupPlan;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRestorePlan($restorePlan)
  {
    $this->restorePlan = $restorePlan;
  }
  
  public function getRestorePlan()
  {
    return $this->restorePlan;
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


class_alias(RestorePlanBinding::class, 'Google_Service_BackupforGKE_RestorePlanBinding');
