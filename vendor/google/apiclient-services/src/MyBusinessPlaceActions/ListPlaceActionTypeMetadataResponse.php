<?php


namespace Google\Service\MyBusinessPlaceActions;

class ListPlaceActionTypeMetadataResponse extends \Google\Collection
{
  protected $collection_key = 'placeActionTypeMetadata';
  
  public $nextPageToken;
  protected $placeActionTypeMetadataType = PlaceActionTypeMetadata::class;
  protected $placeActionTypeMetadataDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPlaceActionTypeMetadata($placeActionTypeMetadata)
  {
    $this->placeActionTypeMetadata = $placeActionTypeMetadata;
  }
  
  public function getPlaceActionTypeMetadata()
  {
    return $this->placeActionTypeMetadata;
  }
}


class_alias(ListPlaceActionTypeMetadataResponse::class, 'Google_Service_MyBusinessPlaceActions_ListPlaceActionTypeMetadataResponse');
