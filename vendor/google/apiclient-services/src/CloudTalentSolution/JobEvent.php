<?php


namespace Google\Service\CloudTalentSolution;

class JobEvent extends \Google\Collection
{
  
  public const TYPE_JOB_EVENT_TYPE_UNSPECIFIED = 'JOB_EVENT_TYPE_UNSPECIFIED';
  
  public const TYPE_IMPRESSION = 'IMPRESSION';
  
  public const TYPE_VIEW = 'VIEW';
  
  public const TYPE_VIEW_REDIRECT = 'VIEW_REDIRECT';
  
  public const TYPE_APPLICATION_START = 'APPLICATION_START';
  
  public const TYPE_APPLICATION_FINISH = 'APPLICATION_FINISH';
  
  public const TYPE_APPLICATION_QUICK_SUBMISSION = 'APPLICATION_QUICK_SUBMISSION';
  
  public const TYPE_APPLICATION_REDIRECT = 'APPLICATION_REDIRECT';
  
  public const TYPE_APPLICATION_START_FROM_SEARCH = 'APPLICATION_START_FROM_SEARCH';
  
  public const TYPE_APPLICATION_REDIRECT_FROM_SEARCH = 'APPLICATION_REDIRECT_FROM_SEARCH';
  
  public const TYPE_APPLICATION_COMPANY_SUBMIT = 'APPLICATION_COMPANY_SUBMIT';
  
  public const TYPE_BOOKMARK = 'BOOKMARK';
  
  public const TYPE_NOTIFICATION = 'NOTIFICATION';
  
  public const TYPE_HIRED = 'HIRED';
  
  public const TYPE_SENT_CV = 'SENT_CV';
  
  public const TYPE_INTERVIEW_GRANTED = 'INTERVIEW_GRANTED';
  protected $collection_key = 'jobs';
  
  public $jobs;
  
  public $type;

  
  public function setJobs($jobs)
  {
    $this->jobs = $jobs;
  }
  
  public function getJobs()
  {
    return $this->jobs;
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


class_alias(JobEvent::class, 'Google_Service_CloudTalentSolution_JobEvent');
