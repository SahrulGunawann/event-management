<?php


namespace Google\Service\AnalyticsReporting;

class Dimension extends \Google\Collection
{
  protected $collection_key = 'histogramBuckets';
  
  public $histogramBuckets;
  
  public $name;

  
  public function setHistogramBuckets($histogramBuckets)
  {
    $this->histogramBuckets = $histogramBuckets;
  }
  
  public function getHistogramBuckets()
  {
    return $this->histogramBuckets;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Dimension::class, 'Google_Service_AnalyticsReporting_Dimension');
