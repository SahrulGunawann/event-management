<?php


namespace Google\Service\PagespeedInsights;

class UserPageLoadMetricV5 extends \Google\Collection
{
  protected $collection_key = 'distributions';
  
  public $category;
  protected $distributionsType = Bucket::class;
  protected $distributionsDataType = 'array';
  
  public $formFactor;
  
  public $median;
  
  public $metricId;
  
  public $percentile;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setDistributions($distributions)
  {
    $this->distributions = $distributions;
  }
  
  public function getDistributions()
  {
    return $this->distributions;
  }
  
  public function setFormFactor($formFactor)
  {
    $this->formFactor = $formFactor;
  }
  
  public function getFormFactor()
  {
    return $this->formFactor;
  }
  
  public function setMedian($median)
  {
    $this->median = $median;
  }
  
  public function getMedian()
  {
    return $this->median;
  }
  
  public function setMetricId($metricId)
  {
    $this->metricId = $metricId;
  }
  
  public function getMetricId()
  {
    return $this->metricId;
  }
  
  public function setPercentile($percentile)
  {
    $this->percentile = $percentile;
  }
  
  public function getPercentile()
  {
    return $this->percentile;
  }
}


class_alias(UserPageLoadMetricV5::class, 'Google_Service_PagespeedInsights_UserPageLoadMetricV5');
