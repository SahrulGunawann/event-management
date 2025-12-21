<?php


namespace Google\Service\BigQueryReservation;

class Assignment extends \Google\Model
{
  
  public const JOB_TYPE_JOB_TYPE_UNSPECIFIED = 'JOB_TYPE_UNSPECIFIED';
  
  public const JOB_TYPE_PIPELINE = 'PIPELINE';
  
  public const JOB_TYPE_QUERY = 'QUERY';
  
  public const JOB_TYPE_ML_EXTERNAL = 'ML_EXTERNAL';
  
  public const JOB_TYPE_BACKGROUND = 'BACKGROUND';
  
  public const JOB_TYPE_CONTINUOUS = 'CONTINUOUS';
  
  public const JOB_TYPE_BACKGROUND_CHANGE_DATA_CAPTURE = 'BACKGROUND_CHANGE_DATA_CAPTURE';
  
  public const JOB_TYPE_BACKGROUND_COLUMN_METADATA_INDEX = 'BACKGROUND_COLUMN_METADATA_INDEX';
  
  public const JOB_TYPE_BACKGROUND_SEARCH_INDEX_REFRESH = 'BACKGROUND_SEARCH_INDEX_REFRESH';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public $assignee;
  
  public $enableGeminiInBigquery;
  
  public $jobType;
  
  public $name;
  protected $schedulingPolicyType = SchedulingPolicy::class;
  protected $schedulingPolicyDataType = '';
  
  public $state;

  
  public function setAssignee($assignee)
  {
    $this->assignee = $assignee;
  }
  
  public function getAssignee()
  {
    return $this->assignee;
  }
  
  public function setEnableGeminiInBigquery($enableGeminiInBigquery)
  {
    $this->enableGeminiInBigquery = $enableGeminiInBigquery;
  }
  
  public function getEnableGeminiInBigquery()
  {
    return $this->enableGeminiInBigquery;
  }
  
  public function setJobType($jobType)
  {
    $this->jobType = $jobType;
  }
  
  public function getJobType()
  {
    return $this->jobType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSchedulingPolicy(SchedulingPolicy $schedulingPolicy)
  {
    $this->schedulingPolicy = $schedulingPolicy;
  }
  
  public function getSchedulingPolicy()
  {
    return $this->schedulingPolicy;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(Assignment::class, 'Google_Service_BigQueryReservation_Assignment');
