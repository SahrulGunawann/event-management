<?php


namespace Google\Service\Config;

class DeploymentOperationMetadata extends \Google\Model
{
  
  public const STEP_DEPLOYMENT_STEP_UNSPECIFIED = 'DEPLOYMENT_STEP_UNSPECIFIED';
  
  public const STEP_PREPARING_STORAGE_BUCKET = 'PREPARING_STORAGE_BUCKET';
  
  public const STEP_DOWNLOADING_BLUEPRINT = 'DOWNLOADING_BLUEPRINT';
  
  public const STEP_RUNNING_TF_INIT = 'RUNNING_TF_INIT';
  
  public const STEP_RUNNING_TF_PLAN = 'RUNNING_TF_PLAN';
  
  public const STEP_RUNNING_TF_APPLY = 'RUNNING_TF_APPLY';
  
  public const STEP_RUNNING_TF_DESTROY = 'RUNNING_TF_DESTROY';
  
  public const STEP_RUNNING_TF_VALIDATE = 'RUNNING_TF_VALIDATE';
  
  public const STEP_UNLOCKING_DEPLOYMENT = 'UNLOCKING_DEPLOYMENT';
  
  public const STEP_SUCCEEDED = 'SUCCEEDED';
  
  public const STEP_FAILED = 'FAILED';
  
  public const STEP_VALIDATING_REPOSITORY = 'VALIDATING_REPOSITORY';
  
  public const STEP_RUNNING_QUOTA_VALIDATION = 'RUNNING_QUOTA_VALIDATION';
  protected $applyResultsType = ApplyResults::class;
  protected $applyResultsDataType = '';
  
  public $build;
  
  public $logs;
  
  public $step;

  
  public function setApplyResults(ApplyResults $applyResults)
  {
    $this->applyResults = $applyResults;
  }
  
  public function getApplyResults()
  {
    return $this->applyResults;
  }
  
  public function setBuild($build)
  {
    $this->build = $build;
  }
  
  public function getBuild()
  {
    return $this->build;
  }
  
  public function setLogs($logs)
  {
    $this->logs = $logs;
  }
  
  public function getLogs()
  {
    return $this->logs;
  }
  
  public function setStep($step)
  {
    $this->step = $step;
  }
  
  public function getStep()
  {
    return $this->step;
  }
}


class_alias(DeploymentOperationMetadata::class, 'Google_Service_Config_DeploymentOperationMetadata');
