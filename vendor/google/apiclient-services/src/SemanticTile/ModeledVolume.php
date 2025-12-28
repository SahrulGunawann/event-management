<?php


namespace Google\Service\SemanticTile;

class ModeledVolume extends \Google\Collection
{
  protected $collection_key = 'strips';
  protected $stripsType = TriangleStrip::class;
  protected $stripsDataType = 'array';
  protected $vertexOffsetsType = Vertex3DList::class;
  protected $vertexOffsetsDataType = '';

  
  public function setStrips($strips)
  {
    $this->strips = $strips;
  }
  
  public function getStrips()
  {
    return $this->strips;
  }
  
  public function setVertexOffsets(Vertex3DList $vertexOffsets)
  {
    $this->vertexOffsets = $vertexOffsets;
  }
  
  public function getVertexOffsets()
  {
    return $this->vertexOffsets;
  }
}


class_alias(ModeledVolume::class, 'Google_Service_SemanticTile_ModeledVolume');
