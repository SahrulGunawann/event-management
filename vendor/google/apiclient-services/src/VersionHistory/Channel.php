<?php


namespace Google\Service\VersionHistory;

class Channel extends \Google\Model
{
  public const CHANNEL_TYPE_CHANNEL_TYPE_UNSPECIFIED = 'CHANNEL_TYPE_UNSPECIFIED';
  
  public const CHANNEL_TYPE_STABLE = 'STABLE';
  
  public const CHANNEL_TYPE_BETA = 'BETA';
  
  public const CHANNEL_TYPE_DEV = 'DEV';
  
  public const CHANNEL_TYPE_CANARY = 'CANARY';
  
  public const CHANNEL_TYPE_CANARY_ASAN = 'CANARY_ASAN';
  public const CHANNEL_TYPE_ALL = 'ALL';
  
  public const CHANNEL_TYPE_EXTENDED = 'EXTENDED';
  
  public const CHANNEL_TYPE_LTS = 'LTS';
  
  public const CHANNEL_TYPE_LTC = 'LTC';
  
  public $channelType;
  
  public $name;

  
  public function setChannelType($channelType)
  {
    $this->channelType = $channelType;
  }
  
  public function getChannelType()
  {
    return $this->channelType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Channel::class, 'Google_Service_VersionHistory_Channel');
