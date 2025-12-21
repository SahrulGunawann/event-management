<?php


namespace Google\Service\MigrationCenterAPI;

class ImportJob extends \Google\Model
{
  
  public const STATE_IMPORT_JOB_STATE_UNSPECIFIED = 'IMPORT_JOB_STATE_UNSPECIFIED';
  
  public const STATE_IMPORT_JOB_STATE_PENDING = 'IMPORT_JOB_STATE_PENDING';
  
  public const STATE_IMPORT_JOB_STATE_RUNNING = 'IMPORT_JOB_STATE_RUNNING';
  
  public const STATE_IMPORT_JOB_STATE_COMPLETED = 'IMPORT_JOB_STATE_COMPLETED';
  
  public const STATE_IMPORT_JOB_STATE_FAILED = 'IMPORT_JOB_STATE_FAILED';
  
  public const STATE_IMPORT_JOB_STATE_VALIDATING = 'IMPORT_JOB_STATE_VALIDATING';
  
  public const STATE_IMPORT_JOB_STATE_FAILED_VALIDATION = 'IMPORT_JOB_STATE_FAILED_VALIDATION';
  
  public const STATE_IMPORT_JOB_STATE_READY = 'IMPORT_JOB_STATE_READY';
  
  public $assetSource;
  
  public $completeTime;
  
  public $createTime;
  
  public $displayName;
  protected $executionReportType = ExecutionReport::class;
  protected $executionReportDataType = '';
  
  public $labels;
  
  public $name;
  
  public $state;
  
  public $updateTime;
  protected $validationReportType = ValidationReport::class;
  protected $validationReportDataType = '';

  
  public function setAssetSource($assetSource)
  {
    $this->assetSource = $assetSource;
  }
  
  public function getAssetSource()
  {
    return $this->assetSource;
  }
  
  public function setCompleteTime($completeTime)
  {
    $this->completeTime = $completeTime;
  }
  
  public function getCompleteTime()
  {
    return $this->completeTime;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExecutionReport(ExecutionReport $executionReport)
  {
    $this->executionReport = $executionReport;
  }
  
  public function getExecutionReport()
  {
    return $this->executionReport;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setValidationReport(ValidationReport $validationReport)
  {
    $this->validationReport = $validationReport;
  }
  
  public function getValidationReport()
  {
    return $this->validationReport;
  }
}


class_alias(ImportJob::class, 'Google_Service_MigrationCenterAPI_ImportJob');
