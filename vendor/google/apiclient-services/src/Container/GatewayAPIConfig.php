<?php


namespace Google\Service\Container;

class GatewayAPIConfig extends \Google\Model
{
  
  public const CHANNEL_CHANNEL_UNSPECIFIED = 'CHANNEL_UNSPECIFIED';
  
  public const CHANNEL_CHANNEL_DISABLED = 'CHANNEL_DISABLED';
  
  public const CHANNEL_CHANNEL_EXPERIMENTAL = 'CHANNEL_EXPERIMENTAL';
  
  public const CHANNEL_CHANNEL_STANDARD = 'CHANNEL_STANDARD';
  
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


class_alias(GatewayAPIConfig::class, 'Google_Service_Container_GatewayAPIConfig');
