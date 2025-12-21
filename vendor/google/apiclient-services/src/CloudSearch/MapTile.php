<?php


namespace Google\Service\CloudSearch;

class MapTile extends \Google\Model
{
  protected $imageUrlType = SafeUrlProto::class;
  protected $imageUrlDataType = '';
  
  public $tileX;
  
  public $tileY;

  
  public function setImageUrl(SafeUrlProto $imageUrl)
  {
    $this->imageUrl = $imageUrl;
  }
  
  public function getImageUrl()
  {
    return $this->imageUrl;
  }
  public function setTileX($tileX)
  {
    $this->tileX = $tileX;
  }
  public function getTileX()
  {
    return $this->tileX;
  }
  public function setTileY($tileY)
  {
    $this->tileY = $tileY;
  }
  public function getTileY()
  {
    return $this->tileY;
  }
}


class_alias(MapTile::class, 'Google_Service_CloudSearch_MapTile');
