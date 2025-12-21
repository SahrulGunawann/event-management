<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListNasTrialDetailsResponse extends \Google\Collection
{
  protected $collection_key = 'nasTrialDetails';
  protected $nasTrialDetailsType = GoogleCloudAiplatformV1NasTrialDetail::class;
  protected $nasTrialDetailsDataType = 'array';
  
  public $nextPageToken;

  
  public function setNasTrialDetails($nasTrialDetails)
  {
    $this->nasTrialDetails = $nasTrialDetails;
  }
  
  public function getNasTrialDetails()
  {
    return $this->nasTrialDetails;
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


class_alias(GoogleCloudAiplatformV1ListNasTrialDetailsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListNasTrialDetailsResponse');
