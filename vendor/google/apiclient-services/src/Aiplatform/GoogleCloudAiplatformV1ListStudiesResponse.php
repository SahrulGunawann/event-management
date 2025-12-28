<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListStudiesResponse extends \Google\Collection
{
  protected $collection_key = 'studies';
  
  public $nextPageToken;
  protected $studiesType = GoogleCloudAiplatformV1Study::class;
  protected $studiesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setStudies($studies)
  {
    $this->studies = $studies;
  }
  
  public function getStudies()
  {
    return $this->studies;
  }
}


class_alias(GoogleCloudAiplatformV1ListStudiesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListStudiesResponse');
