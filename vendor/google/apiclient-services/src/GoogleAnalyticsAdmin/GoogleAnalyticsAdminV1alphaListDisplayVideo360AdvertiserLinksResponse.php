<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaListDisplayVideo360AdvertiserLinksResponse extends \Google\Collection
{
  protected $collection_key = 'displayVideo360AdvertiserLinks';
  protected $displayVideo360AdvertiserLinksType = GoogleAnalyticsAdminV1alphaDisplayVideo360AdvertiserLink::class;
  protected $displayVideo360AdvertiserLinksDataType = 'array';
  
  public $nextPageToken;

  
  public function setDisplayVideo360AdvertiserLinks($displayVideo360AdvertiserLinks)
  {
    $this->displayVideo360AdvertiserLinks = $displayVideo360AdvertiserLinks;
  }
  
  public function getDisplayVideo360AdvertiserLinks()
  {
    return $this->displayVideo360AdvertiserLinks;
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


class_alias(GoogleAnalyticsAdminV1alphaListDisplayVideo360AdvertiserLinksResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaListDisplayVideo360AdvertiserLinksResponse');
