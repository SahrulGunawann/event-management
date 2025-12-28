<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaBatchCreateUserLinksResponse extends \Google\Collection
{
  protected $collection_key = 'userLinks';
  protected $userLinksType = GoogleAnalyticsAdminV1alphaUserLink::class;
  protected $userLinksDataType = 'array';

  
  public function setUserLinks($userLinks)
  {
    $this->userLinks = $userLinks;
  }
  
  public function getUserLinks()
  {
    return $this->userLinks;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaBatchCreateUserLinksResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaBatchCreateUserLinksResponse');
