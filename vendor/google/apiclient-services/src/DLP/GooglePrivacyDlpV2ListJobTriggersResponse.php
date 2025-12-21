<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ListJobTriggersResponse extends \Google\Collection
{
  protected $collection_key = 'jobTriggers';
  protected $jobTriggersType = GooglePrivacyDlpV2JobTrigger::class;
  protected $jobTriggersDataType = 'array';
  
  public $nextPageToken;

  
  public function setJobTriggers($jobTriggers)
  {
    $this->jobTriggers = $jobTriggers;
  }
  
  public function getJobTriggers()
  {
    return $this->jobTriggers;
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


class_alias(GooglePrivacyDlpV2ListJobTriggersResponse::class, 'Google_Service_DLP_GooglePrivacyDlpV2ListJobTriggersResponse');
