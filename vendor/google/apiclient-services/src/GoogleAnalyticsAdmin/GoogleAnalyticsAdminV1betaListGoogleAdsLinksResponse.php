<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaListGoogleAdsLinksResponse extends \Google\Collection
{
  protected $collection_key = 'googleAdsLinks';
  protected $googleAdsLinksType = GoogleAnalyticsAdminV1betaGoogleAdsLink::class;
  protected $googleAdsLinksDataType = 'array';
  
  public $nextPageToken;

  
  public function setGoogleAdsLinks($googleAdsLinks)
  {
    $this->googleAdsLinks = $googleAdsLinks;
  }
  
  public function getGoogleAdsLinks()
  {
    return $this->googleAdsLinks;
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


class_alias(GoogleAnalyticsAdminV1betaListGoogleAdsLinksResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaListGoogleAdsLinksResponse');
