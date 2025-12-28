<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1QueryMetricsResponseSliceDataPointConversationMeasureQaTagScore extends \Google\Model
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


class_alias(GoogleCloudContactcenterinsightsV1alpha1QueryMetricsResponseSliceDataPointConversationMeasureQaTagScore::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1QueryMetricsResponseSliceDataPointConversationMeasureQaTagScore');
