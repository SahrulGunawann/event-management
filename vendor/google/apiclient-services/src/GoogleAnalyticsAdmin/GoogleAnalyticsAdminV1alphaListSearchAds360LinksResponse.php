<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaListSearchAds360LinksResponse extends \Google\Collection
{
  protected $collection_key = 'searchAds360Links';
  
  public $nextPageToken;
  protected $searchAds360LinksType = GoogleAnalyticsAdminV1alphaSearchAds360Link::class;
  protected $searchAds360LinksDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSearchAds360Links($searchAds360Links)
  {
    $this->searchAds360Links = $searchAds360Links;
  }
  
  public function getSearchAds360Links()
  {
    return $this->searchAds360Links;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaListSearchAds360LinksResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaListSearchAds360LinksResponse');
