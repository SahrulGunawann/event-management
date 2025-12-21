<?php


namespace Google\Service\Bigquery;

class Cluster extends \Google\Collection
{
  protected $collection_key = 'featureValues';
  
  public $centroidId;
  
  public $count;
  protected $featureValuesType = FeatureValue::class;
  protected $featureValuesDataType = 'array';

  
  public function setCentroidId($centroidId)
  {
    $this->centroidId = $centroidId;
  }
  
  public function getCentroidId()
  {
    return $this->centroidId;
  }
  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setFeatureValues($featureValues)
  {
    $this->featureValues = $featureValues;
  }
  
  public function getFeatureValues()
  {
    return $this->featureValues;
  }
}


class_alias(Cluster::class, 'Google_Service_Bigquery_Cluster');
