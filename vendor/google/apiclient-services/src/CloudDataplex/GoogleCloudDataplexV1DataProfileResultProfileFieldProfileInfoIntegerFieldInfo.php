<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataProfileResultProfileFieldProfileInfoIntegerFieldInfo extends \Google\Collection
{
  protected $collection_key = 'quartiles';
  
  public $average;
  
  public $max;
  
  public $min;
  
  public $quartiles;
  
  public $standardDeviation;

  public function setAverage($average)
  {
    $this->average = $average;
  }
  public function getAverage()
  {
    return $this->average;
  }
  
  public function setMax($max)
  {
    $this->max = $max;
  }
  
  public function getMax()
  {
    return $this->max;
  }
  
  public function setMin($min)
  {
    $this->min = $min;
  }
  
  public function getMin()
  {
    return $this->min;
  }
  
  public function setQuartiles($quartiles)
  {
    $this->quartiles = $quartiles;
  }
  
  public function getQuartiles()
  {
    return $this->quartiles;
  }
  public function setStandardDeviation($standardDeviation)
  {
    $this->standardDeviation = $standardDeviation;
  }
  public function getStandardDeviation()
  {
    return $this->standardDeviation;
  }
}


class_alias(GoogleCloudDataplexV1DataProfileResultProfileFieldProfileInfoIntegerFieldInfo::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataProfileResultProfileFieldProfileInfoIntegerFieldInfo');
