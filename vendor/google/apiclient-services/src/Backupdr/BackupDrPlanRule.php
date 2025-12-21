<?php


namespace Google\Service\Backupdr;

class BackupDrPlanRule extends \Google\Model
{
  
  public $lastSuccessfulBackupTime;
  
  public $ruleId;

  
  public function setLastSuccessfulBackupTime($lastSuccessfulBackupTime)
  {
    $this->lastSuccessfulBackupTime = $lastSuccessfulBackupTime;
  }
  
  public function getLastSuccessfulBackupTime()
  {
    return $this->lastSuccessfulBackupTime;
  }
  
  public function setRuleId($ruleId)
  {
    $this->ruleId = $ruleId;
  }
  
  public function getRuleId()
  {
    return $this->ruleId;
  }
}


class_alias(BackupDrPlanRule::class, 'Google_Service_Backupdr_BackupDrPlanRule');
