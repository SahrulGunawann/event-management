<?php


namespace Google\Service\SemanticTile;

class Vertex2DList extends \Google\Collection
{
  protected $collection_key = 'yOffsets';
  public $xOffsets;
  public $yOffsets;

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
}


class_alias(Vertex2DList::class, 'Google_Service_SemanticTile_Vertex2DList');
