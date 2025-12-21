<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListTrialsResponse extends \Google\Collection
{
  protected $collection_key = 'trials';
  
  public $nextPageToken;
  protected $trialsType = GoogleCloudAiplatformV1Trial::class;
  protected $trialsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTrials($trials)
  {
    $this->trials = $trials;
  }
  
  public function getTrials()
  {
    return $this->trials;
  }
}


class_alias(GoogleCloudAiplatformV1ListTrialsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListTrialsResponse');
