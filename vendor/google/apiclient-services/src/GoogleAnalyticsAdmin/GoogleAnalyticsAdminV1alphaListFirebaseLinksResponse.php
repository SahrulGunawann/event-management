<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaListFirebaseLinksResponse extends \Google\Collection
{
  protected $collection_key = 'firebaseLinks';
  protected $firebaseLinksType = GoogleAnalyticsAdminV1alphaFirebaseLink::class;
  protected $firebaseLinksDataType = 'array';
  
  public $nextPageToken;

  
  public function setFirebaseLinks($firebaseLinks)
  {
    $this->firebaseLinks = $firebaseLinks;
  }
  
  public function getFirebaseLinks()
  {
    return $this->firebaseLinks;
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


class_alias(GoogleAnalyticsAdminV1alphaListFirebaseLinksResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaListFirebaseLinksResponse');
