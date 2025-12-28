<?php


namespace Google\Service\PolicyAnalyzer;

class GoogleCloudPolicyanalyzerV1QueryActivityResponse extends \Google\Collection
{
  protected $collection_key = 'activities';
  protected $activitiesType = GoogleCloudPolicyanalyzerV1Activity::class;
  protected $activitiesDataType = 'array';
  
  public $nextPageToken;

  
  public function setActivities($activities)
  {
    $this->activities = $activities;
  }
  
  public function getActivities()
  {
    return $this->activities;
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


class_alias(GoogleCloudPolicyanalyzerV1QueryActivityResponse::class, 'Google_Service_PolicyAnalyzer_GoogleCloudPolicyanalyzerV1QueryActivityResponse');
