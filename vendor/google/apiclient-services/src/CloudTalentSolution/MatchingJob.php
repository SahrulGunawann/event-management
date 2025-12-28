<?php


namespace Google\Service\CloudTalentSolution;

class MatchingJob extends \Google\Model
{
  protected $commuteInfoType = CommuteInfo::class;
  protected $commuteInfoDataType = '';
  protected $jobType = Job::class;
  protected $jobDataType = '';
  
  public $jobSummary;
  
  public $jobTitleSnippet;
  
  public $searchTextSnippet;

  
  public function setCommuteInfo(CommuteInfo $commuteInfo)
  {
    $this->commuteInfo = $commuteInfo;
  }
  
  public function getCommuteInfo()
  {
    return $this->commuteInfo;
  }
  
  public function setJob(Job $job)
  {
    $this->job = $job;
  }
  
  public function getJob()
  {
    return $this->job;
  }
  
  public function setJobSummary($jobSummary)
  {
    $this->jobSummary = $jobSummary;
  }
  
  public function getJobSummary()
  {
    return $this->jobSummary;
  }
  
  public function setJobTitleSnippet($jobTitleSnippet)
  {
    $this->jobTitleSnippet = $jobTitleSnippet;
  }
  
  public function getJobTitleSnippet()
  {
    return $this->jobTitleSnippet;
  }
  
  public function setSearchTextSnippet($searchTextSnippet)
  {
    $this->searchTextSnippet = $searchTextSnippet;
  }
  
  public function getSearchTextSnippet()
  {
    return $this->searchTextSnippet;
  }
}


class_alias(MatchingJob::class, 'Google_Service_CloudTalentSolution_MatchingJob');
