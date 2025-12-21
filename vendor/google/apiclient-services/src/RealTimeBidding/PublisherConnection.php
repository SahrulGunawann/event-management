<?php


namespace Google\Service\RealTimeBidding;

class PublisherConnection extends \Google\Model
{
  
  public const BIDDING_STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const BIDDING_STATE_PENDING = 'PENDING';
  
  public const BIDDING_STATE_REJECTED = 'REJECTED';
  
  public const BIDDING_STATE_APPROVED = 'APPROVED';
  
  public const PUBLISHER_PLATFORM_PUBLISHER_PLATFORM_UNSPECIFIED = 'PUBLISHER_PLATFORM_UNSPECIFIED';
  
  public const PUBLISHER_PLATFORM_GOOGLE_AD_MANAGER = 'GOOGLE_AD_MANAGER';
  
  public const PUBLISHER_PLATFORM_ADMOB = 'ADMOB';
  
  public $biddingState;
  
  public $createTime;
  
  public $displayName;
  
  public $name;
  
  public $publisherPlatform;

  
  public function setBiddingState($biddingState)
  {
    $this->biddingState = $biddingState;
  }
  
  public function getBiddingState()
  {
    return $this->biddingState;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPublisherPlatform($publisherPlatform)
  {
    $this->publisherPlatform = $publisherPlatform;
  }
  
  public function getPublisherPlatform()
  {
    return $this->publisherPlatform;
  }
}


class_alias(PublisherConnection::class, 'Google_Service_RealTimeBidding_PublisherConnection');
