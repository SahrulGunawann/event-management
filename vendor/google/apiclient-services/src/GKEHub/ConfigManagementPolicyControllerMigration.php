<?php


namespace Google\Service\GKEHub;

class ConfigManagementPolicyControllerMigration extends \Google\Model
{
  
  public const STAGE_STAGE_UNSPECIFIED = 'STAGE_UNSPECIFIED';
  
  public const STAGE_ACM_MANAGED = 'ACM_MANAGED';
  
  public const STAGE_POCO_MANAGED = 'POCO_MANAGED';
  
  public $copyTime;
  
  public $stage;

  
  public function setCopyTime($copyTime)
  {
    $this->copyTime = $copyTime;
  }
  
  public function getCopyTime()
  {
    return $this->copyTime;
  }
  
  public function setStage($stage)
  {
    $this->stage = $stage;
  }
  
  public function getStage()
  {
    return $this->stage;
  }
}


class_alias(ConfigManagementPolicyControllerMigration::class, 'Google_Service_GKEHub_ConfigManagementPolicyControllerMigration');
