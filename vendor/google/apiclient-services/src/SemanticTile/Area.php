<?php


namespace Google\Service\SemanticTile;

class Area extends \Google\Collection
{
  protected $collection_key = 'triangleIndices';
  protected $basemapZOrderType = BasemapZOrder::class;
  protected $basemapZOrderDataType = '';
  public $hasExternalEdges;
  public $internalEdges;
  public $loopBreaks;
  public $triangleIndices;
  public $type;
  protected $vertexOffsetsType = Vertex2DList::class;
  protected $vertexOffsetsDataType = '';
  public $zOrder;

  
  public function setBasemapZOrder(BasemapZOrder $basemapZOrder)
  {
    $this->basemapZOrder = $basemapZOrder;
  }
  
  public function getBasemapZOrder()
  {
    return $this->basemapZOrder;
  }
  public function setHasExternalEdges($hasExternalEdges)
  {
    $this->hasExternalEdges = $hasExternalEdges;
  }
  public function getHasExternalEdges()
  {
    return $this->hasExternalEdges;
  }
  public function setInternalEdges($internalEdges)
  {
    $this->internalEdges = $internalEdges;
  }
  public function getInternalEdges()
  {
    return $this->internalEdges;
  }
  public function setLoopBreaks($loopBreaks)
  {
    $this->loopBreaks = $loopBreaks;
  }
  public function getLoopBreaks()
  {
    return $this->loopBreaks;
  }
  public function setTriangleIndices($triangleIndices)
  {
    $this->triangleIndices = $triangleIndices;
  }
  public function getTriangleIndices()
  {
    return $this->triangleIndices;
  }
  public function setType($type)
  {
    $this->type = $type;
  }
  public function getType()
  {
    return $this->type;
  }
  
  public function setVertexOffsets(Vertex2DList $vertexOffsets)
  {
    $this->vertexOffsets = $vertexOffsets;
  }
  
  public function getVertexOffsets()
  {
    return $this->vertexOffsets;
  }
  public function setZOrder($zOrder)
  {
    $this->zOrder = $zOrder;
  }
  public function getZOrder()
  {
    return $this->zOrder;
  }
}


class_alias(Area::class, 'Google_Service_SemanticTile_Area');
