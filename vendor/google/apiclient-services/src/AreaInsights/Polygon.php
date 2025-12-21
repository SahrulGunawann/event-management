<?php


namespace Google\Service\AreaInsights;

class Polygon extends \Google\Collection
{
  protected $collection_key = 'coordinates';
  protected $coordinatesType = LatLng::class;
  protected $coordinatesDataType = 'array';

  
  public function setCoordinates($coordinates)
  {
    $this->coordinates = $coordinates;
  }
  
  public function getCoordinates()
  {
    return $this->coordinates;
  }
}


class_alias(Polygon::class, 'Google_Service_AreaInsights_Polygon');
