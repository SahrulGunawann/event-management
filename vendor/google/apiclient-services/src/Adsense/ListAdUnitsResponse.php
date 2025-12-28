<?php


namespace Google\Service\Adsense;

class ListAdUnitsResponse extends \Google\Collection
{
  protected $collection_key = 'adUnits';
  protected $adUnitsType = AdUnit::class;
  protected $adUnitsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAdUnits($adUnits)
  {
    $this->adUnits = $adUnits;
  }
  
  public function getAdUnits()
  {
    return $this->adUnits;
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


class_alias(ListAdUnitsResponse::class, 'Google_Service_Adsense_ListAdUnitsResponse');
