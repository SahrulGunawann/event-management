<?php


namespace Google\Service\DatabaseMigrationService;

class BackgroundJobLogEntry extends \Google\Model
{
  
  public const COMPLETION_STATE_JOB_COMPLETION_STATE_UNSPECIFIED = 'JOB_COMPLETION_STATE_UNSPECIFIED';
  
  public const COMPLETION_STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const COMPLETION_STATE_FAILED = 'FAILED';
  
  public const JOB_TYPE_BACKGROUND_JOB_TYPE_UNSPECIFIED = 'BACKGROUND_JOB_TYPE_UNSPECIFIED';
  
  public const JOB_TYPE_BACKGROUND_JOB_TYPE_SOURCE_SEED = 'BACKGROUND_JOB_TYPE_SOURCE_SEED';
  
  public const JOB_TYPE_BACKGROUND_JOB_TYPE_CONVERT = 'BACKGROUND_JOB_TYPE_CONVERT';
  
  public const JOB_TYPE_BACKGROUND_JOB_TYPE_APPLY_DESTINATION = 'BACKGROUND_JOB_TYPE_APPLY_DESTINATION';
  
  public const JOB_TYPE_BACKGROUND_JOB_TYPE_IMPORT_RULES_FILE = 'BACKGROUND_JOB_TYPE_IMPORT_RULES_FILE';
  protected $applyJobDetailsType = ApplyJobDetails::class;
  protected $applyJobDetailsDataType = '';
  
  public $completionComment;
  
  public $completionState;
  protected $convertJobDetailsType = ConvertJobDetails::class;
  protected $convertJobDetailsDataType = '';
  
  public $finishTime;
  
  public $id;
  protected $importRulesJobDetailsType = ImportRulesJobDetails::class;
  protected $importRulesJobDetailsDataType = '';
  
  public $jobType;
  
  public $requestAutocommit;
  protected $seedJobDetailsType = SeedJobDetails::class;
  protected $seedJobDetailsDataType = '';
  
  public $startTime;

  
  public function setApplyJobDetails(ApplyJobDetails $applyJobDetails)
  {
    $this->applyJobDetails = $applyJobDetails;
  }
  
  public function getApplyJobDetails()
  {
    return $this->applyJobDetails;
  }
  
  public function setCompletionComment($completionComment)
  {
    $this->completionComment = $completionComment;
  }
  
  public function getCompletionComment()
  {
    return $this->completionComment;
  }
  
  public function setCompletionState($completionState)
  {
    $this->completionState = $completionState;
  }
  
  public function getCompletionState()
  {
    return $this->completionState;
  }
  
  public function setConvertJobDetails(ConvertJobDetails $convertJobDetails)
  {
    $this->convertJobDetails = $convertJobDetails;
  }
  
  public function getConvertJobDetails()
  {
    return $this->convertJobDetails;
  }
  
  public function setFinishTime($finishTime)
  {
    $this->finishTime = $finishTime;
  }
  
  public function getFinishTime()
  {
    return $this->finishTime;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setImportRulesJobDetails(ImportRulesJobDetails $importRulesJobDetails)
  {
    $this->importRulesJobDetails = $importRulesJobDetails;
  }
  
  public function getImportRulesJobDetails()
  {
    return $this->importRulesJobDetails;
  }
  
  public function setJobType($jobType)
  {
    $this->jobType = $jobType;
  }
  
  public function getJobType()
  {
    return $this->jobType;
  }
  
  public function setRequestAutocommit($requestAutocommit)
  {
    $this->requestAutocommit = $requestAutocommit;
  }
  
  public function getRequestAutocommit()
  {
    return $this->requestAutocommit;
  }
  
  public function setSeedJobDetails(SeedJobDetails $seedJobDetails)
  {
    $this->seedJobDetails = $seedJobDetails;
  }
  
  public function getSeedJobDetails()
  {
    return $this->seedJobDetails;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(BackgroundJobLogEntry::class, 'Google_Service_DatabaseMigrationService_BackgroundJobLogEntry');
