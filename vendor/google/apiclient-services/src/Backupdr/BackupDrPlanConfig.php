<?php


namespace Google\Service\Backupdr;

class BackupDrPlanConfig extends \Google\Collection
{
  protected $collection_key = 'backupDrPlanRules';
  protected $backupDrPlanRulesType = BackupDrPlanRule::class;
  protected $backupDrPlanRulesDataType = 'array';

  
  public function setBackupDrPlanRules($backupDrPlanRules)
  {
    $this->backupDrPlanRules = $backupDrPlanRules;
  }
  
  public function getBackupDrPlanRules()
  {
    return $this->backupDrPlanRules;
  }
}


class_alias(BackupDrPlanConfig::class, 'Google_Service_Backupdr_BackupDrPlanConfig');
