<?php


namespace Google\Service\MyBusinessPlaceActions;

class ListPlaceActionLinksResponse extends \Google\Collection
{
  protected $collection_key = 'placeActionLinks';
  
  public $nextPageToken;
  protected $placeActionLinksType = PlaceActionLink::class;
  protected $placeActionLinksDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPlaceActionLinks($placeActionLinks)
  {
    $this->placeActionLinks = $placeActionLinks;
  }
  
  public function getPlaceActionLinks()
  {
    return $this->placeActionLinks;
  }
}


class_alias(ListPlaceActionLinksResponse::class, 'Google_Service_MyBusinessPlaceActions_ListPlaceActionLinksResponse');
