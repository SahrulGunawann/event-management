<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaListUserLinksResponse extends \Google\Collection
{
  protected $collection_key = 'userLinks';
  
  public $nextPageToken;
  protected $userLinksType = GoogleAnalyticsAdminV1alphaUserLink::class;
  protected $userLinksDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUserLinks($userLinks)
  {
    $this->userLinks = $userLinks;
  }
  
  public function getUserLinks()
  {
    return $this->userLinks;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaListUserLinksResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaListUserLinksResponse');
