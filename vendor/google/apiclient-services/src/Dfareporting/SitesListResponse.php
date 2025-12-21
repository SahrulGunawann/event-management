<?php


namespace Google\Service\Dfareporting;

class SitesListResponse extends \Google\Collection
{
  protected $collection_key = 'sites';
  
  public $kind;
  
  public $nextPageToken;
  protected $sitesType = Site::class;
  protected $sitesDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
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


class_alias(SitesListResponse::class, 'Google_Service_Dfareporting_SitesListResponse');
