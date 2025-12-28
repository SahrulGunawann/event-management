<?php


namespace Google\Service\DisplayVideo;

class ListGoogleAudiencesResponse extends \Google\Collection
{
  protected $collection_key = 'googleAudiences';
  protected $googleAudiencesType = GoogleAudience::class;
  protected $googleAudiencesDataType = 'array';
  
  public $nextPageToken;

  
  public function setGoogleAudiences($googleAudiences)
  {
    $this->googleAudiences = $googleAudiences;
  }
  
  public function getGoogleAudiences()
  {
    return $this->googleAudiences;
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


class_alias(ListGoogleAudiencesResponse::class, 'Google_Service_DisplayVideo_ListGoogleAudiencesResponse');
