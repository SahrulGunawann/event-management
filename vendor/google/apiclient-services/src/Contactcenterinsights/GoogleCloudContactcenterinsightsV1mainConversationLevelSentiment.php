<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainConversationLevelSentiment extends \Google\Model
{
  
  public $channelTag;
  protected $sentimentDataType = GoogleCloudContactcenterinsightsV1mainSentimentData::class;
  protected $sentimentDataDataType = '';

  
  public function setChannelTag($channelTag)
  {
    $this->channelTag = $channelTag;
  }
  
  public function getChannelTag()
  {
    return $this->channelTag;
  }
  
  public function setSentimentData(GoogleCloudContactcenterinsightsV1mainSentimentData $sentimentData)
  {
    $this->sentimentData = $sentimentData;
  }
  
  public function getSentimentData()
  {
    return $this->sentimentData;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainConversationLevelSentiment::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainConversationLevelSentiment');
