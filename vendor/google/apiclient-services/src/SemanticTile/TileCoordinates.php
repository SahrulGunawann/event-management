<?php


namespace Google\Service\SemanticTile;

class TileCoordinates extends \Google\Model
{
  public $x;
  public $y;
  public $zoom;

  public function setX($x)
  {
    $this->x = $x;
  }
  public function getX()
  {
    return $this->x;
  }
  public function setY($y)
  {
    $this->y = $y;
  }
  public function getY()
  {
    return $this->y;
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


class_alias(TileCoordinates::class, 'Google_Service_SemanticTile_TileCoordinates');
