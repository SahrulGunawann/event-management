<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2SearchResponseTileNavigationResult extends \Google\Collection
{
  protected $collection_key = 'tiles';
  protected $tilesType = GoogleCloudRetailV2Tile::class;
  protected $tilesDataType = 'array';

  
  public function setTiles($tiles)
  {
    $this->tiles = $tiles;
  }
  
  public function getTiles()
  {
    return $this->tiles;
  }
}


class_alias(GoogleCloudRetailV2SearchResponseTileNavigationResult::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2SearchResponseTileNavigationResult');
