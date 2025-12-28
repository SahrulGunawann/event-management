<?php


namespace Google\Service\AreaInsights;

class CustomArea extends \Google\Model
{
  protected $polygonType = Polygon::class;
  protected $polygonDataType = '';

  
  public function setPolygon(Polygon $polygon)
  {
    $this->polygon = $polygon;
  }
  
  public function getPolygon()
  {
    return $this->polygon;
  }
}


class_alias(CustomArea::class, 'Google_Service_AreaInsights_CustomArea');
