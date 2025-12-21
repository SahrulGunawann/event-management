<?php


namespace Google\Service\Bigquery;

class Job extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "principalSubject" => "principal_subject",
        "userEmail" => "user_email",
  ];
  protected $configurationType = JobConfiguration::class;
  protected $configurationDataType = '';
  
  public $etag;
  
  public $id;
  protected $jobCreationReasonType = JobCreationReason::class;
  protected $jobCreationReasonDataType = '';
  protected $jobReferenceType = JobReference::class;
  protected $jobReferenceDataType = '';
  
  public $kind;
  
  public $principalSubject;
  
  public $selfLink;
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
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setJobCreationReason(JobCreationReason $jobCreationReason)
  {
    $this->jobCreationReason = $jobCreationReason;
  }
  
  public function getJobCreationReason()
  {
    return $this->jobCreationReason;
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
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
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


class_alias(Job::class, 'Google_Service_Bigquery_Job');
