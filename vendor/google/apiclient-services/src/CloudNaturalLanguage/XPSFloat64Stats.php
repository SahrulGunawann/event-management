<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSFloat64Stats extends \Google\Collection
{
  protected $collection_key = 'quantiles';
  protected $commonStatsType = XPSCommonStats::class;
  protected $commonStatsDataType = '';
  protected $histogramBucketsType = XPSFloat64StatsHistogramBucket::class;
  protected $histogramBucketsDataType = 'array';
  
  public $mean;
  
  public $quantiles;
  
  public $standardDeviation;

  
  public function setCommonStats(XPSCommonStats $commonStats)
  {
    $this->commonStats = $commonStats;
  }
  
  public function getCommonStats()
  {
    return $this->commonStats;
  }
  
  public function setHistogramBuckets($histogramBuckets)
  {
    $this->histogramBuckets = $histogramBuckets;
  }
  
  public function getHistogramBuckets()
  {
    return $this->histogramBuckets;
  }
  public function setMean($mean)
  {
    $this->mean = $mean;
  }
  public function getMean()
  {
    return $this->mean;
  }
  public function setQuantiles($quantiles)
  {
    $this->quantiles = $quantiles;
  }
  public function getQuantiles()
  {
    return $this->quantiles;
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


class_alias(XPSFloat64Stats::class, 'Google_Service_CloudNaturalLanguage_XPSFloat64Stats');
