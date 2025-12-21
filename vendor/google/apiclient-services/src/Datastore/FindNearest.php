<?php


namespace Google\Service\Datastore;

class FindNearest extends \Google\Model
{
  
  public const DISTANCE_MEASURE_DISTANCE_MEASURE_UNSPECIFIED = 'DISTANCE_MEASURE_UNSPECIFIED';
  
  public const DISTANCE_MEASURE_EUCLIDEAN = 'EUCLIDEAN';
  
  public const DISTANCE_MEASURE_COSINE = 'COSINE';
  
  public const DISTANCE_MEASURE_DOT_PRODUCT = 'DOT_PRODUCT';
  
  public $distanceMeasure;
  
  public $distanceResultProperty;
  
  public $distanceThreshold;
  
  public $limit;
  protected $queryVectorType = Value::class;
  protected $queryVectorDataType = '';
  protected $vectorPropertyType = PropertyReference::class;
  protected $vectorPropertyDataType = '';

  
  public function setDistanceMeasure($distanceMeasure)
  {
    $this->distanceMeasure = $distanceMeasure;
  }
  
  public function getDistanceMeasure()
  {
    return $this->distanceMeasure;
  }
  
  public function setDistanceResultProperty($distanceResultProperty)
  {
    $this->distanceResultProperty = $distanceResultProperty;
  }
  
  public function getDistanceResultProperty()
  {
    return $this->distanceResultProperty;
  }
  public function setDistanceThreshold($distanceThreshold)
  {
    $this->distanceThreshold = $distanceThreshold;
  }
  public function getDistanceThreshold()
  {
    return $this->distanceThreshold;
  }
  
  public function setLimit($limit)
  {
    $this->limit = $limit;
  }
  
  public function getLimit()
  {
    return $this->limit;
  }
  
  public function setQueryVector(Value $queryVector)
  {
    $this->queryVector = $queryVector;
  }
  
  public function getQueryVector()
  {
    return $this->queryVector;
  }
  
  public function setVectorProperty(PropertyReference $vectorProperty)
  {
    $this->vectorProperty = $vectorProperty;
  }
  
  public function getVectorProperty()
  {
    return $this->vectorProperty;
  }
}


class_alias(FindNearest::class, 'Google_Service_Datastore_FindNearest');
