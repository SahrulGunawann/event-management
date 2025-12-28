<?php


namespace Google\Service\Bigquery;

class JobReference extends \Google\Model
{
  
  public $jobId;
  
  public $location;
  
  public $projectId;

  
  public function setJobId($jobId)
  {
    $this->jobId = $jobId;
  }
  
  public function getJobId()
  {
    return $this->jobId;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
}


class_alias(JobReference::class, 'Google_Service_Bigquery_JobReference');
