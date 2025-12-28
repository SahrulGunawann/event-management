<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1CalculateStatsResponseTimeSeriesInterval extends \Google\Model
{
  
  public $conversationCount;
  
  public $startTime;

  
  public function setConversationCount($conversationCount)
  {
    $this->conversationCount = $conversationCount;
  }
  
  public function getConversationCount()
  {
    return $this->conversationCount;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1CalculateStatsResponseTimeSeriesInterval::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1CalculateStatsResponseTimeSeriesInterval');
