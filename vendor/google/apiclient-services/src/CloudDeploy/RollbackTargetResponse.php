<?php


namespace Google\Service\CloudDeploy;

class RollbackTargetResponse extends \Google\Model
{
  protected $rollbackConfigType = RollbackTargetConfig::class;
  protected $rollbackConfigDataType = '';

  
  public function setRollbackConfig(RollbackTargetConfig $rollbackConfig)
  {
    $this->rollbackConfig = $rollbackConfig;
  }
  
  public function getRollbackConfig()
  {
    return $this->rollbackConfig;
  }
}


class_alias(RollbackTargetResponse::class, 'Google_Service_CloudDeploy_RollbackTargetResponse');
