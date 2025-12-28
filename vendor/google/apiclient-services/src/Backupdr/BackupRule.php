<?php


namespace Google\Service\Backupdr;

class BackupRule extends \Google\Model
{
  
  public $backupRetentionDays;
  
  public $ruleId;
  protected $standardScheduleType = StandardSchedule::class;
  protected $standardScheduleDataType = '';

  
  public function setBackupRetentionDays($backupRetentionDays)
  {
    $this->backupRetentionDays = $backupRetentionDays;
  }
  
  public function getBackupRetentionDays()
  {
    return $this->backupRetentionDays;
  }
  
  public function setRuleId($ruleId)
  {
    $this->ruleId = $ruleId;
  }
  
  public function getRuleId()
  {
    return $this->ruleId;
  }
  
  public function setStandardSchedule(StandardSchedule $standardSchedule)
  {
    $this->standardSchedule = $standardSchedule;
  }
  
  public function getStandardSchedule()
  {
    return $this->standardSchedule;
  }
}


class_alias(BackupRule::class, 'Google_Service_Backupdr_BackupRule');
