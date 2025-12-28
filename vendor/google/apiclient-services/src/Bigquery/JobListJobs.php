<?php


namespace Google\Service\Bigquery;

class JobListJobs extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "principalSubject" => "principal_subject",
        "userEmail" => "user_email",
  ];
  protected $configurationType = JobConfiguration::class;
  protected $configurationDataType = '';
  protected $errorResultType = ErrorProto::class;
  protected $errorResultDataType = '';
  
  public $id;
  protected $jobReferenceType = JobReference::class;
  protected $jobReferenceDataType = '';
  
  public $kind;
  
  public $principalSubject;
  
  public $state;
  protected $statisticsType = JobStatistics::class;
  protected $statisticsDataType = '';
  protected $statusType = JobStatus::class;
  protected $statusDataType = '';
  
  public $userEmail;

  
  public function setConfiguration(JobConfiguration $configuration)
  {
    $this->configuration = $configuration;
  }
  
  public function getConfiguration()
  {
    return $this->configuration;
  }
  
  public function setErrorResult(ErrorProto $errorResult)
  {
    $this->errorResult = $errorResult;
  }
  
  public function getErrorResult()
  {
    return $this->errorResult;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setJobReference(JobReference $jobReference)
  {
    $this->jobReference = $jobReference;
  }
  
  public function getJobReference()
  {
    return $this->jobReference;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPrincipalSubject($principalSubject)
  {
    $this->principalSubject = $principalSubject;
  }
  
  public function getPrincipalSubject()
  {
    return $this->principalSubject;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStatistics(JobStatistics $statistics)
  {
    $this->statistics = $statistics;
  }
  
  public function getStatistics()
  {
    return $this->statistics;
  }
  
  public function setStatus(JobStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setUserEmail($userEmail)
  {
    $this->userEmail = $userEmail;
  }
  
  public function getUserEmail()
  {
    return $this->userEmail;
  }
}


class_alias(JobListJobs::class, 'Google_Service_Bigquery_JobListJobs');
