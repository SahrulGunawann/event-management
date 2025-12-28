<?php


namespace Google\Service\SemanticTile;

class TriangleStrip extends \Google\Collection
{
  protected $collection_key = 'vertexIndices';
  public $vertexIndices;

  public function setVertexIndices($vertexIndices)
  {
    $this->vertexIndices = $vertexIndices;
  }
  public function getVertexIndices()
  {
    return $this->vertexIndices;
  }
}


class_alias(TriangleStrip::class, 'Google_Service_SemanticTile_TriangleStrip');
