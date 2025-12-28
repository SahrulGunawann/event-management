<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ListDlpJobsResponse extends \Google\Collection
{
  protected $collection_key = 'jobs';
  protected $jobsType = GooglePrivacyDlpV2DlpJob::class;
  protected $jobsDataType = 'array';
  
  public $nextPageToken;

  
  public function setJobs($jobs)
  {
    $this->jobs = $jobs;
  }
  
  public function getJobs()
  {
    return $this->jobs;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GooglePrivacyDlpV2ListDlpJobsResponse::class, 'Google_Service_DLP_GooglePrivacyDlpV2ListDlpJobsResponse');
