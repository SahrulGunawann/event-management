<?php


namespace Google\Service\SemanticTile;

class Line extends \Google\Model
{
  protected $basemapZOrderType = BasemapZOrder::class;
  protected $basemapZOrderDataType = '';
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


class_alias(Line::class, 'Google_Service_SemanticTile_Line');
