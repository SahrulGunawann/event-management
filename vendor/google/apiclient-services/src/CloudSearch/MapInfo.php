<?php


namespace Google\Service\CloudSearch;

class MapInfo extends \Google\Collection
{
  protected $collection_key = 'mapTile';
  
  public $lat;
  protected $locationUrlType = SafeUrlProto::class;
  protected $locationUrlDataType = '';
  
  public $long;
  protected $mapTileType = MapTile::class;
  protected $mapTileDataType = 'array';
  
  public $zoom;

  public function setLat($lat)
  {
    $this->lat = $lat;
  }
  public function getLat()
  {
    return $this->lat;
  }
  
  public function setLocationUrl(SafeUrlProto $locationUrl)
  {
    $this->locationUrl = $locationUrl;
  }
  
  public function getLocationUrl()
  {
    return $this->locationUrl;
  }
  public function setLong($long)
  {
    $this->long = $long;
  }
  public function getLong()
  {
    return $this->long;
  }
  
  public function setMapTile($mapTile)
  {
    $this->mapTile = $mapTile;
  }
  
  public function getMapTile()
  {
    return $this->mapTile;
  }
  
  public function setZoom($zoom)
  {
    $this->zoom = $zoom;
  }
  
  public function getZoom()
  {
    return $this->zoom;
  }
}


class_alias(MapInfo::class, 'Google_Service_CloudSearch_MapInfo');
