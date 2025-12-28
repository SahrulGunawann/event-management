<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainQueryMetricsResponseSliceDataPoint extends \Google\Model
{
  protected $conversationMeasureType = GoogleCloudContactcenterinsightsV1mainQueryMetricsResponseSliceDataPointConversationMeasure::class;
  protected $conversationMeasureDataType = '';
  protected $intervalType = GoogleTypeInterval::class;
  protected $intervalDataType = '';

  
  public function setConversationMeasure(GoogleCloudContactcenterinsightsV1mainQueryMetricsResponseSliceDataPointConversationMeasure $conversationMeasure)
  {
    $this->conversationMeasure = $conversationMeasure;
  }
  
  public function getConversationMeasure()
  {
    return $this->conversationMeasure;
  }
  
  public function setInterval(GoogleTypeInterval $interval)
  {
    $this->interval = $interval;
  }
  
  public function getInterval()
  {
    return $this->interval;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainQueryMetricsResponseSliceDataPoint::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainQueryMetricsResponseSliceDataPoint');
