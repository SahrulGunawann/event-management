<?php


namespace Google\Service\SemanticTile;

class BasemapZOrder extends \Google\Model
{
  public $zGrade;
  public $zPlane;
  public $zWithinGrade;

  public function setZGrade($zGrade)
  {
    $this->zGrade = $zGrade;
  }
  public function getZGrade()
  {
    return $this->zGrade;
  }
  public function setZPlane($zPlane)
  {
    $this->zPlane = $zPlane;
  }
  public function getZPlane()
  {
    return $this->zPlane;
  }
  public function setZWithinGrade($zWithinGrade)
  {
    $this->zWithinGrade = $zWithinGrade;
  }
  public function getZWithinGrade()
  {
    return $this->zWithinGrade;
  }
}


class_alias(BasemapZOrder::class, 'Google_Service_SemanticTile_BasemapZOrder');
