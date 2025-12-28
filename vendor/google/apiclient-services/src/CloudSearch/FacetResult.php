<?php


namespace Google\Service\CloudSearch;

class FacetResult extends \Google\Collection
{
  protected $collection_key = 'buckets';
  protected $bucketsType = FacetBucket::class;
  protected $bucketsDataType = 'array';
  
  public $objectType;
  
  public $operatorName;
  
  public $sourceName;

  
  public function setBuckets($buckets)
  {
    $this->buckets = $buckets;
  }
  
  public function getBuckets()
  {
    return $this->buckets;
  }
  
  public function setObjectType($objectType)
  {
    $this->objectType = $objectType;
  }
  
  public function getObjectType()
  {
    return $this->objectType;
  }
  
  public function setOperatorName($operatorName)
  {
    $this->operatorName = $operatorName;
  }
  
  public function getOperatorName()
  {
    return $this->operatorName;
  }
  
  public function setSourceName($sourceName)
  {
    $this->sourceName = $sourceName;
  }
  
  public function getSourceName()
  {
    return $this->sourceName;
  }
}


class_alias(FacetResult::class, 'Google_Service_CloudSearch_FacetResult');
