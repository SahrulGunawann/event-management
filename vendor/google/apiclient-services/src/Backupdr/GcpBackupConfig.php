<?php


namespace Google\Service\Backupdr;

class GcpBackupConfig extends \Google\Collection
{
  protected $collection_key = 'backupPlanRules';
  
  public $backupPlan;
  
  public $backupPlanAssociation;
  
  public $backupPlanDescription;
  
  public $backupPlanRevisionId;
  
  public $backupPlanRevisionName;
  
  public $backupPlanRules;

  
  public function setBackupPlan($backupPlan)
  {
    $this->backupPlan = $backupPlan;
  }
  
  public function getBackupPlan()
  {
    return $this->backupPlan;
  }
  
  public function setBackupPlanAssociation($backupPlanAssociation)
  {
    $this->backupPlanAssociation = $backupPlanAssociation;
  }
  
  public function getBackupPlanAssociation()
  {
    return $this->backupPlanAssociation;
  }
  
  public function setBackupPlanDescription($backupPlanDescription)
  {
    $this->backupPlanDescription = $backupPlanDescription;
  }
  
  public function getBackupPlanDescription()
  {
    return $this->backupPlanDescription;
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
  
  public function setBackupPlanRules($backupPlanRules)
  {
    $this->backupPlanRules = $backupPlanRules;
  }
  
  public function getBackupPlanRules()
  {
    return $this->backupPlanRules;
  }
}


class_alias(GcpBackupConfig::class, 'Google_Service_Backupdr_GcpBackupConfig');
