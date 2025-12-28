<?php


namespace Google\Service\SaaSServiceManagement;

class RolloutControl extends \Google\Model
{
  
  public const ACTION_ROLLOUT_ACTION_UNSPECIFIED = 'ROLLOUT_ACTION_UNSPECIFIED';
  
  public const ACTION_ROLLOUT_ACTION_RUN = 'ROLLOUT_ACTION_RUN';
  
  public const ACTION_ROLLOUT_ACTION_PAUSE = 'ROLLOUT_ACTION_PAUSE';
  
  public const ACTION_ROLLOUT_ACTION_CANCEL = 'ROLLOUT_ACTION_CANCEL';
  
  public $action;
  protected $runParamsType = RunRolloutActionParams::class;
  protected $runParamsDataType = '';

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setRunParams(RunRolloutActionParams $runParams)
  {
    $this->runParams = $runParams;
  }
  
  public function getRunParams()
  {
    return $this->runParams;
  }
}


class_alias(RolloutControl::class, 'Google_Service_SaaSServiceManagement_RolloutControl');
