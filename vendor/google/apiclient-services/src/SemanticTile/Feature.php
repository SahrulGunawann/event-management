<?php


namespace Google\Service\SemanticTile;

class Feature extends \Google\Collection
{
  protected $collection_key = 'relations';
  public $displayName;
  protected $geometryType = Geometry::class;
  protected $geometryDataType = '';
  public $placeId;
  protected $relationsType = Relation::class;
  protected $relationsDataType = 'array';
  protected $segmentInfoType = SegmentInfo::class;
  protected $segmentInfoDataType = '';
  public $type;

  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGeometry(Geometry $geometry)
  {
    $this->geometry = $geometry;
  }
  
  public function getGeometry()
  {
    return $this->geometry;
  }
  public function setPlaceId($placeId)
  {
    $this->placeId = $placeId;
  }
  public function getPlaceId()
  {
    return $this->placeId;
  }
  
  public function setRelations($relations)
  {
    $this->relations = $relations;
  }
  
  public function getRelations()
  {
    return $this->relations;
  }
  
  public function setSegmentInfo(SegmentInfo $segmentInfo)
  {
    $this->segmentInfo = $segmentInfo;
  }
  
  public function getSegmentInfo()
  {
    return $this->segmentInfo;
  }
  public function setType($type)
  {
    $this->type = $type;
  }
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Feature::class, 'Google_Service_SemanticTile_Feature');
