<?php


namespace Google\Service\Backupdr;

class GCPBackupPlanInfo extends \Google\Model
{
  
  public $backupPlan;
  
  public $backupPlanRevisionId;
  
  public $backupPlanRevisionName;
  
  public $backupPlanRuleId;

  
  public function setBackupPlan($backupPlan)
  {
    $this->backupPlan = $backupPlan;
  }
  
  public function getBackupPlan()
  {
    return $this->backupPlan;
  }
  
  public function setBackupPlanRevisionId($backupPlanRevisionId)
  {
    $this->backupPlanRevisionId = $backupPlanRevisionId;
  }
  
  public function getBackupPlanRevisionId()
  {
    return $this->backupPlanRevisionId;
  }
  
  public function setBackupPlanRevisionName($backupPlanRevisionName)
  {
    $this->backupPlanRevisionName = $backupPlanRevisionName;
  }
  
  public function getBackupPlanRevisionName()
  {
    return $this->backupPlanRevisionName;
  }
  
  public function setBackupPlanRuleId($backupPlanRuleId)
  {
    $this->backupPlanRuleId = $backupPlanRuleId;
  }
  
  public function getBackupPlanRuleId()
  {
    return $this->backupPlanRuleId;
  }
}


class_alias(GCPBackupPlanInfo::class, 'Google_Service_Backupdr_GCPBackupPlanInfo');
