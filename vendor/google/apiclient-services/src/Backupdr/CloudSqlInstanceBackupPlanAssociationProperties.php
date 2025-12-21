<?php


namespace Google\Service\Backupdr;

class CloudSqlInstanceBackupPlanAssociationProperties extends \Google\Model
{
  
  public $instanceCreateTime;

  
  public function setInstanceCreateTime($instanceCreateTime)
  {
    $this->instanceCreateTime = $instanceCreateTime;
  }
  
  public function getInstanceCreateTime()
  {
    return $this->instanceCreateTime;
  }
}


class_alias(CloudSqlInstanceBackupPlanAssociationProperties::class, 'Google_Service_Backupdr_CloudSqlInstanceBackupPlanAssociationProperties');
