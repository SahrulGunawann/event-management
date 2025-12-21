<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DlpJob extends \Google\Collection
{
  
  public const STATE_JOB_STATE_UNSPECIFIED = 'JOB_STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_DONE = 'DONE';
  
  public const STATE_CANCELED = 'CANCELED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const TYPE_DLP_JOB_TYPE_UNSPECIFIED = 'DLP_JOB_TYPE_UNSPECIFIED';
  
  public const TYPE_INSPECT_JOB = 'INSPECT_JOB';
  
  public const TYPE_RISK_ANALYSIS_JOB = 'RISK_ANALYSIS_JOB';
  protected $collection_key = 'errors';
  protected $actionDetailsType = GooglePrivacyDlpV2ActionDetails::class;
  protected $actionDetailsDataType = 'array';
  
  public $createTime;
  
  public $endTime;
  protected $errorsType = GooglePrivacyDlpV2Error::class;
  protected $errorsDataType = 'array';
  protected $inspectDetailsType = GooglePrivacyDlpV2InspectDataSourceDetails::class;
  protected $inspectDetailsDataType = '';
  
  public $jobTriggerName;
  
  public $lastModified;
  
  public $name;
  protected $riskDetailsType = GooglePrivacyDlpV2AnalyzeDataSourceRiskDetails::class;
  protected $riskDetailsDataType = '';
  
  public $startTime;
  
  public $state;
  
  public $type;

  
  public function setActionDetails($actionDetails)
  {
    $this->actionDetails = $actionDetails;
  }
  
  public function getActionDetails()
  {
    return $this->actionDetails;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setInspectDetails(GooglePrivacyDlpV2InspectDataSourceDetails $inspectDetails)
  {
    $this->inspectDetails = $inspectDetails;
  }
  
  public function getInspectDetails()
  {
    return $this->inspectDetails;
  }
  
  public function setJobTriggerName($jobTriggerName)
  {
    $this->jobTriggerName = $jobTriggerName;
  }
  
  public function getJobTriggerName()
  {
    return $this->jobTriggerName;
  }
  
  public function setLastModified($lastModified)
  {
    $this->lastModified = $lastModified;
  }
  
  public function getLastModified()
  {
    return $this->lastModified;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRiskDetails(GooglePrivacyDlpV2AnalyzeDataSourceRiskDetails $riskDetails)
  {
    $this->riskDetails = $riskDetails;
  }
  
  public function getRiskDetails()
  {
    return $this->riskDetails;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GooglePrivacyDlpV2DlpJob::class, 'Google_Service_DLP_GooglePrivacyDlpV2DlpJob');
