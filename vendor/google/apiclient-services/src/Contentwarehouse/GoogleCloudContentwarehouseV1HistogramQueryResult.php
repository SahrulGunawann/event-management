<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1HistogramQueryResult extends \Google\Model
{
  
  public $histogram;
  
  public $histogramQuery;

  
  public function setHistogram($histogram)
  {
    $this->histogram = $histogram;
  }
  
  public function getHistogram()
  {
    return $this->histogram;
  }
  
  public function setHistogramQuery($histogramQuery)
  {
    $this->histogramQuery = $histogramQuery;
  }
  
  public function getHistogramQuery()
  {
    return $this->histogramQuery;
  }
}


class_alias(GoogleCloudContentwarehouseV1HistogramQueryResult::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1HistogramQueryResult');
