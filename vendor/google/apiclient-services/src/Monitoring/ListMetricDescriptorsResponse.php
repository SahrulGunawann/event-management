<?php


namespace Google\Service\Monitoring;

class ListMetricDescriptorsResponse extends \Google\Collection
{
  protected $collection_key = 'metricDescriptors';
  protected $metricDescriptorsType = MetricDescriptor::class;
  protected $metricDescriptorsDataType = 'array';
  
  public $nextPageToken;

  
  public function setMetricDescriptors($metricDescriptors)
  {
    $this->metricDescriptors = $metricDescriptors;
  }
  
  public function getMetricDescriptors()
  {
    return $this->metricDescriptors;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListMetricDescriptorsResponse::class, 'Google_Service_Monitoring_ListMetricDescriptorsResponse');
