<?php


namespace Google\Service\BackupforGKE;

class BackupPlanBinding extends \Google\Model
{
  
  public $backupPlan;
  protected $backupPlanDetailsType = BackupPlanDetails::class;
  protected $backupPlanDetailsDataType = '';
  
  public $cluster;
  
  public $createTime;
  
  public $etag;
  
  public $name;
  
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
  
  public function setBackupPlanDetails(BackupPlanDetails $backupPlanDetails)
  {
    $this->backupPlanDetails = $backupPlanDetails;
  }
  
  public function getBackupPlanDetails()
  {
    return $this->backupPlanDetails;
  }
  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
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


class_alias(BackupPlanBinding::class, 'Google_Service_BackupforGKE_BackupPlanBinding');
