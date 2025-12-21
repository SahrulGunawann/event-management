<?php


namespace Google\Service\SemanticTile;

class Geometry extends \Google\Collection
{
  protected $collection_key = 'modeledVolumes';
  protected $areasType = Area::class;
  protected $areasDataType = 'array';
  protected $extrudedAreasType = ExtrudedArea::class;
  protected $extrudedAreasDataType = 'array';
  protected $linesType = Line::class;
  protected $linesDataType = 'array';
  protected $modeledVolumesType = ModeledVolume::class;
  protected $modeledVolumesDataType = 'array';

  
  public function setAreas($areas)
  {
    $this->areas = $areas;
  }
  
  public function getAreas()
  {
    return $this->areas;
  }
  
  public function setExtrudedAreas($extrudedAreas)
  {
    $this->extrudedAreas = $extrudedAreas;
  }
  
  public function getExtrudedAreas()
  {
    return $this->extrudedAreas;
  }
  
  public function setLines($lines)
  {
    $this->lines = $lines;
  }
  
  public function getLines()
  {
    return $this->lines;
  }
  
  public function setModeledVolumes($modeledVolumes)
  {
    $this->modeledVolumes = $modeledVolumes;
  }
  
  public function getModeledVolumes()
  {
    return $this->modeledVolumes;
  }
}


class_alias(Geometry::class, 'Google_Service_SemanticTile_Geometry');
