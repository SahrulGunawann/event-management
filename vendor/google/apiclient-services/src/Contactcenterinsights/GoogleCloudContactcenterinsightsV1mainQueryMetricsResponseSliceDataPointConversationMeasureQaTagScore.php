<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainQueryMetricsResponseSliceDataPointConversationMeasureQaTagScore extends \Google\Model
{
  
  public $averageTagNormalizedScore;
  
  public $tag;

  public function setAverageTagNormalizedScore($averageTagNormalizedScore)
  {
    $this->averageTagNormalizedScore = $averageTagNormalizedScore;
  }
  public function getAverageTagNormalizedScore()
  {
    return $this->averageTagNormalizedScore;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainQueryMetricsResponseSliceDataPointConversationMeasureQaTagScore::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainQueryMetricsResponseSliceDataPointConversationMeasureQaTagScore');
