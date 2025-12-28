<?php


namespace Google\Service\SemanticTile;

class Vertex3DList extends \Google\Collection
{
  protected $collection_key = 'zOffsets';
  public $xOffsets;
  public $yOffsets;
  public $zOffsets;

  public function setXOffsets($xOffsets)
  {
    $this->xOffsets = $xOffsets;
  }
  public function getXOffsets()
  {
    return $this->xOffsets;
  }
  public function setYOffsets($yOffsets)
  {
    $this->yOffsets = $yOffsets;
  }
  public function getYOffsets()
  {
    return $this->yOffsets;
  }
  public function setZOffsets($zOffsets)
  {
    $this->zOffsets = $zOffsets;
  }
  public function getZOffsets()
  {
    return $this->zOffsets;
  }
}


class_alias(Vertex3DList::class, 'Google_Service_SemanticTile_Vertex3DList');
