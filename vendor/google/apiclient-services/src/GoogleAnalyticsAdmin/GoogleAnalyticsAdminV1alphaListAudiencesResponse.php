<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaListAudiencesResponse extends \Google\Collection
{
  protected $collection_key = 'audiences';
  protected $audiencesType = GoogleAnalyticsAdminV1alphaAudience::class;
  protected $audiencesDataType = 'array';
  
  public $nextPageToken;

  
  public function setAudiences($audiences)
  {
    $this->audiences = $audiences;
  }
  
  public function getAudiences()
  {
    return $this->audiences;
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


class_alias(GoogleAnalyticsAdminV1alphaListAudiencesResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaListAudiencesResponse');
