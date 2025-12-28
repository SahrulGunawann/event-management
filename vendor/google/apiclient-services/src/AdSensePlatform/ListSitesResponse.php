<?php


namespace Google\Service\AdSensePlatform;

class ListSitesResponse extends \Google\Collection
{
  protected $collection_key = 'sites';
  
  public $nextPageToken;
  protected $sitesType = Site::class;
  protected $sitesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSites($sites)
  {
    $this->sites = $sites;
  }
  
  public function getSites()
  {
    return $this->sites;
  }
}


class_alias(ListSitesResponse::class, 'Google_Service_AdSensePlatform_ListSitesResponse');
