<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1QueryMetricsResponseSliceDataPoint extends \Google\Model
{
  protected $conversationMeasureType = GoogleCloudContactcenterinsightsV1alpha1QueryMetricsResponseSliceDataPointConversationMeasure::class;
  protected $conversationMeasureDataType = '';
  protected $intervalType = GoogleTypeInterval::class;
  protected $intervalDataType = '';

  
  public function setConversationMeasure(GoogleCloudContactcenterinsightsV1alpha1QueryMetricsResponseSliceDataPointConversationMeasure $conversationMeasure)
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


class_alias(GoogleCloudContactcenterinsightsV1alpha1QueryMetricsResponseSliceDataPoint::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1QueryMetricsResponseSliceDataPoint');
