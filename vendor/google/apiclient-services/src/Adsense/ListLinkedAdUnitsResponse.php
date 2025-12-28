<?php


namespace Google\Service\Adsense;

class ListLinkedAdUnitsResponse extends \Google\Collection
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


class_alias(ListLinkedAdUnitsResponse::class, 'Google_Service_Adsense_ListLinkedAdUnitsResponse');
