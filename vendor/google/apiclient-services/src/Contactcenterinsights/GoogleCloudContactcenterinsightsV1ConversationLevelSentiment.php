<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ConversationLevelSentiment extends \Google\Model
{
  
  public $channelTag;
  protected $sentimentDataType = GoogleCloudContactcenterinsightsV1SentimentData::class;
  protected $sentimentDataDataType = '';

  
  public function setChannelTag($channelTag)
  {
    $this->channelTag = $channelTag;
  }
  
  public function getChannelTag()
  {
    return $this->channelTag;
  }
  
  public function setSentimentData(GoogleCloudContactcenterinsightsV1SentimentData $sentimentData)
  {
    $this->sentimentData = $sentimentData;
  }
  
  public function getSentimentData()
  {
    return $this->sentimentData;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1ConversationLevelSentiment::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ConversationLevelSentiment');
