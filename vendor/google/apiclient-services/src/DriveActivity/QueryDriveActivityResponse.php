<?php


namespace Google\Service\DriveActivity;

class QueryDriveActivityResponse extends \Google\Collection
{
  protected $collection_key = 'activities';
  protected $activitiesType = DriveActivity::class;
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


class_alias(QueryDriveActivityResponse::class, 'Google_Service_DriveActivity_QueryDriveActivityResponse');
