<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListSchedulesResponse extends \Google\Collection
{
  protected $collection_key = 'schedules';
  
  public $nextPageToken;
  protected $schedulesType = GoogleCloudAiplatformV1Schedule::class;
  protected $schedulesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSchedules($schedules)
  {
    $this->schedules = $schedules;
  }
  
  public function getSchedules()
  {
    return $this->schedules;
  }
}


class_alias(GoogleCloudAiplatformV1ListSchedulesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListSchedulesResponse');
