<?php


namespace Google\Service\AIPlatformNotebooks;

class InstanceConfig extends \Google\Model
{
  
  public $enableHealthMonitoring;
  
  public $notebookUpgradeSchedule;

  
  public function setEnableHealthMonitoring($enableHealthMonitoring)
  {
    $this->enableHealthMonitoring = $enableHealthMonitoring;
  }
  
  public function getEnableHealthMonitoring()
  {
    return $this->enableHealthMonitoring;
  }
  
  public function setNotebookUpgradeSchedule($notebookUpgradeSchedule)
  {
    $this->notebookUpgradeSchedule = $notebookUpgradeSchedule;
  }
  
  public function getNotebookUpgradeSchedule()
  {
    return $this->notebookUpgradeSchedule;
  }
}


class_alias(InstanceConfig::class, 'Google_Service_AIPlatformNotebooks_InstanceConfig');
