<?php


namespace Google\Service\Container;

class ReleaseChannel extends \Google\Model
{
  
  public const CHANNEL_UNSPECIFIED = 'UNSPECIFIED';
  
  public const CHANNEL_RAPID = 'RAPID';
  
  public const CHANNEL_REGULAR = 'REGULAR';
  
  public const CHANNEL_STABLE = 'STABLE';
  
  public const CHANNEL_EXTENDED = 'EXTENDED';
  
  public $channel;

  
  public function setChannel($channel)
  {
    $this->channel = $channel;
  }
  
  public function getChannel()
  {
    return $this->channel;
  }
}


class_alias(ReleaseChannel::class, 'Google_Service_Container_ReleaseChannel');
