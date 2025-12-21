<?php


namespace Google\Service\CloudSearch;

class YouTubeLiveBroadcastEvent extends \Google\Model
{
  
  public $brandAccountGaiaId;
  
  public $broadcastId;
  
  public $channelId;
  
  public $viewUrl;

  
  public function setBrandAccountGaiaId($brandAccountGaiaId)
  {
    $this->brandAccountGaiaId = $brandAccountGaiaId;
  }
  
  public function getBrandAccountGaiaId()
  {
    return $this->brandAccountGaiaId;
  }
  
  public function setBroadcastId($broadcastId)
  {
    $this->broadcastId = $broadcastId;
  }
  
  public function getBroadcastId()
  {
    return $this->broadcastId;
  }
  
  public function setChannelId($channelId)
  {
    $this->channelId = $channelId;
  }
  
  public function getChannelId()
  {
    return $this->channelId;
  }
  
  public function setViewUrl($viewUrl)
  {
    $this->viewUrl = $viewUrl;
  }
  
  public function getViewUrl()
  {
    return $this->viewUrl;
  }
}


class_alias(YouTubeLiveBroadcastEvent::class, 'Google_Service_CloudSearch_YouTubeLiveBroadcastEvent');
