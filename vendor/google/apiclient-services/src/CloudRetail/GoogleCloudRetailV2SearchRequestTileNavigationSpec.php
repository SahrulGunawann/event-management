<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2SearchRequestTileNavigationSpec extends \Google\Collection
{
  protected $collection_key = 'appliedTiles';
  protected $appliedTilesType = GoogleCloudRetailV2Tile::class;
  protected $appliedTilesDataType = 'array';
  
  public $tileNavigationRequested;

  
  public function setAppliedTiles($appliedTiles)
  {
    $this->appliedTiles = $appliedTiles;
  }
  
  public function getAppliedTiles()
  {
    return $this->appliedTiles;
  }
  
  public function setTileNavigationRequested($tileNavigationRequested)
  {
    $this->tileNavigationRequested = $tileNavigationRequested;
  }
  
  public function getTileNavigationRequested()
  {
    return $this->tileNavigationRequested;
  }
}


class_alias(GoogleCloudRetailV2SearchRequestTileNavigationSpec::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2SearchRequestTileNavigationSpec');
