<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ListExternalApisResponse extends \Google\Collection
{
  protected $collection_key = 'externalApis';
  protected $externalApisType = GoogleCloudApihubV1ExternalApi::class;
  protected $externalApisDataType = 'array';
  
  public $nextPageToken;

  
  public function setExternalApis($externalApis)
  {
    $this->externalApis = $externalApis;
  }
  
  public function getExternalApis()
  {
    return $this->externalApis;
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


class_alias(GoogleCloudApihubV1ListExternalApisResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1ListExternalApisResponse');
