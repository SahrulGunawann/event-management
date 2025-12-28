<?php


namespace Google\Service\SemanticTile;

class ExtrudedArea extends \Google\Model
{
  protected $areaType = Area::class;
  protected $areaDataType = '';
  public $maxZ;
  public $minZ;

  
  public function setArea(Area $area)
  {
    $this->area = $area;
  }
  
  public function getArea()
  {
    return $this->area;
  }
  public function setMaxZ($maxZ)
  {
    $this->maxZ = $maxZ;
  }
  public function getMaxZ()
  {
    return $this->maxZ;
  }
  public function setMinZ($minZ)
  {
    $this->minZ = $minZ;
  }
  public function getMinZ()
  {
    return $this->minZ;
  }
}


class_alias(ExtrudedArea::class, 'Google_Service_SemanticTile_ExtrudedArea');
