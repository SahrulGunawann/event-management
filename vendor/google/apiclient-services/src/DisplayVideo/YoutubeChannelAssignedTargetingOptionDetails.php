<?php


namespace Google\Service\DisplayVideo;

class YoutubeChannelAssignedTargetingOptionDetails extends \Google\Model
{
  
  public $channelId;
  
  public $negative;

  
  public function setChannelId($channelId)
  {
    $this->channelId = $channelId;
  }
  
  public function getChannelId()
  {
    return $this->channelId;
  }
  
  public function setNegative($negative)
  {
    $this->negative = $negative;
  }
  
  public function getNegative()
  {
    return $this->negative;
  }
}


class_alias(YoutubeChannelAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_YoutubeChannelAssignedTargetingOptionDetails');
