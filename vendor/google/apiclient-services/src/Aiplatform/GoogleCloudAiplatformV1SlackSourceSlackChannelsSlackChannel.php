<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SlackSourceSlackChannelsSlackChannel extends \Google\Model
{
  
  public $channelId;
  
  public $endTime;
  
  public $startTime;

  
  public function setChannelId($channelId)
  {
    $this->channelId = $channelId;
  }
  
  public function getChannelId()
  {
    return $this->channelId;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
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


class_alias(GoogleCloudAiplatformV1SlackSourceSlackChannelsSlackChannel::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SlackSourceSlackChannelsSlackChannel');
