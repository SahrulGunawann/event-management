<?php


namespace Google\Service\Config;

class PreviewOperationMetadata extends \Google\Model
{
  
  public const STEP_PREVIEW_STEP_UNSPECIFIED = 'PREVIEW_STEP_UNSPECIFIED';
  
  public const STEP_PREPARING_STORAGE_BUCKET = 'PREPARING_STORAGE_BUCKET';
  
  public const STEP_DOWNLOADING_BLUEPRINT = 'DOWNLOADING_BLUEPRINT';
  
  public const STEP_RUNNING_TF_INIT = 'RUNNING_TF_INIT';
  
  public const STEP_RUNNING_TF_PLAN = 'RUNNING_TF_PLAN';
  
  public const STEP_FETCHING_DEPLOYMENT = 'FETCHING_DEPLOYMENT';
  
  public const STEP_LOCKING_DEPLOYMENT = 'LOCKING_DEPLOYMENT';
  
  public const STEP_UNLOCKING_DEPLOYMENT = 'UNLOCKING_DEPLOYMENT';
  
  public const STEP_SUCCEEDED = 'SUCCEEDED';
  
  public const STEP_FAILED = 'FAILED';
  
  public const STEP_VALIDATING_REPOSITORY = 'VALIDATING_REPOSITORY';
  
  public $build;
  
  public $logs;
  protected $previewArtifactsType = PreviewArtifacts::class;
  protected $previewArtifactsDataType = '';
  
  public $step;

  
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
  
  public function setPreviewArtifacts(PreviewArtifacts $previewArtifacts)
  {
    $this->previewArtifacts = $previewArtifacts;
  }
  
  public function getPreviewArtifacts()
  {
    return $this->previewArtifacts;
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


class_alias(PreviewOperationMetadata::class, 'Google_Service_Config_PreviewOperationMetadata');
