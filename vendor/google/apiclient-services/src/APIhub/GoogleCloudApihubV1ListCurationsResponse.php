<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ListCurationsResponse extends \Google\Collection
{
  protected $collection_key = 'curations';
  protected $curationsType = GoogleCloudApihubV1Curation::class;
  protected $curationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCurations($curations)
  {
    $this->curations = $curations;
  }
  
  public function getCurations()
  {
    return $this->curations;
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


class_alias(GoogleCloudApihubV1ListCurationsResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1ListCurationsResponse');
