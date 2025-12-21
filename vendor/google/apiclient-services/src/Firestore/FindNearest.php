<?php


namespace Google\Service\Firestore;

class FindNearest extends \Google\Model
{
  
  public const DISTANCE_MEASURE_DISTANCE_MEASURE_UNSPECIFIED = 'DISTANCE_MEASURE_UNSPECIFIED';
  
  public const DISTANCE_MEASURE_EUCLIDEAN = 'EUCLIDEAN';
  
  public const DISTANCE_MEASURE_COSINE = 'COSINE';
  
  public const DISTANCE_MEASURE_DOT_PRODUCT = 'DOT_PRODUCT';
  
  public $distanceMeasure;
  
  public $distanceResultField;
  
  public $distanceThreshold;
  
  public $limit;
  protected $queryVectorType = Value::class;
  protected $queryVectorDataType = '';
  protected $vectorFieldType = FieldReference::class;
  protected $vectorFieldDataType = '';

  
  public function setDistanceMeasure($distanceMeasure)
  {
    $this->distanceMeasure = $distanceMeasure;
  }
  
  public function getDistanceMeasure()
  {
    return $this->distanceMeasure;
  }
  
  public function setDistanceResultField($distanceResultField)
  {
    $this->distanceResultField = $distanceResultField;
  }
  
  public function getDistanceResultField()
  {
    return $this->distanceResultField;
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
  
  public function setVectorField(FieldReference $vectorField)
  {
    $this->vectorField = $vectorField;
  }
  
  public function getVectorField()
  {
    return $this->vectorField;
  }
}


class_alias(FindNearest::class, 'Google_Service_Firestore_FindNearest');
