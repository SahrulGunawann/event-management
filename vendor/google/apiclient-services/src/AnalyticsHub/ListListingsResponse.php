<?php


namespace Google\Service\AnalyticsHub;

class ListListingsResponse extends \Google\Collection
{
  protected $collection_key = 'listings';
  protected $listingsType = Listing::class;
  protected $listingsDataType = 'array';
  
  public $nextPageToken;

  
  public function setListings($listings)
  {
    $this->listings = $listings;
  }
  
  public function getListings()
  {
    return $this->listings;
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


class_alias(ListListingsResponse::class, 'Google_Service_AnalyticsHub_ListListingsResponse');
