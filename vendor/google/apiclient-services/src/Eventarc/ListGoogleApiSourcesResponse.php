<?php


namespace Google\Service\Eventarc;

class ListGoogleApiSourcesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $googleApiSourcesType = GoogleApiSource::class;
  protected $googleApiSourcesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setGoogleApiSources($googleApiSources)
  {
    $this->googleApiSources = $googleApiSources;
  }
  
  public function getGoogleApiSources()
  {
    return $this->googleApiSources;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListGoogleApiSourcesResponse::class, 'Google_Service_Eventarc_ListGoogleApiSourcesResponse');
