<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PlaceAreaSummary extends \Google\Collection
{
  protected $collection_key = 'contentBlocks';
  protected $contentBlocksType = GoogleMapsPlacesV1ContentBlock::class;
  protected $contentBlocksDataType = 'array';
  
  public $flagContentUri;

  
  public function setContentBlocks($contentBlocks)
  {
    $this->contentBlocks = $contentBlocks;
  }
  
  public function getContentBlocks()
  {
    return $this->contentBlocks;
  }
  
  public function setFlagContentUri($flagContentUri)
  {
    $this->flagContentUri = $flagContentUri;
  }
  
  public function getFlagContentUri()
  {
    return $this->flagContentUri;
  }
}


class_alias(GoogleMapsPlacesV1PlaceAreaSummary::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PlaceAreaSummary');
