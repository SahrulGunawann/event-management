<?php


namespace Google\Service\DisplayVideo;

class AdGroupAd extends \Google\Collection
{
  
  public const ENTITY_STATUS_ENTITY_STATUS_UNSPECIFIED = 'ENTITY_STATUS_UNSPECIFIED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_ACTIVE = 'ENTITY_STATUS_ACTIVE';
  
  public const ENTITY_STATUS_ENTITY_STATUS_ARCHIVED = 'ENTITY_STATUS_ARCHIVED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_DRAFT = 'ENTITY_STATUS_DRAFT';
  
  public const ENTITY_STATUS_ENTITY_STATUS_PAUSED = 'ENTITY_STATUS_PAUSED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_SCHEDULED_FOR_DELETION = 'ENTITY_STATUS_SCHEDULED_FOR_DELETION';
  protected $collection_key = 'adUrls';
  
  public $adGroupAdId;
  
  public $adGroupId;
  protected $adPolicyType = AdPolicy::class;
  protected $adPolicyDataType = '';
  protected $adUrlsType = AdUrl::class;
  protected $adUrlsDataType = 'array';
  
  public $advertiserId;
  protected $audioAdType = AudioAd::class;
  protected $audioAdDataType = '';
  protected $bumperAdType = BumperAd::class;
  protected $bumperAdDataType = '';
  
  public $displayName;
  protected $displayVideoSourceAdType = DisplayVideoSourceAd::class;
  protected $displayVideoSourceAdDataType = '';
  
  public $entityStatus;
  protected $inStreamAdType = InStreamAd::class;
  protected $inStreamAdDataType = '';
  protected $mastheadAdType = MastheadAd::class;
  protected $mastheadAdDataType = '';
  
  public $name;
  protected $nonSkippableAdType = NonSkippableAd::class;
  protected $nonSkippableAdDataType = '';
  protected $videoDiscoverAdType = VideoDiscoveryAd::class;
  protected $videoDiscoverAdDataType = '';
  protected $videoPerformanceAdType = VideoPerformanceAd::class;
  protected $videoPerformanceAdDataType = '';

  
  public function setAdGroupAdId($adGroupAdId)
  {
    $this->adGroupAdId = $adGroupAdId;
  }
  
  public function getAdGroupAdId()
  {
    return $this->adGroupAdId;
  }
  
  public function setAdGroupId($adGroupId)
  {
    $this->adGroupId = $adGroupId;
  }
  
  public function getAdGroupId()
  {
    return $this->adGroupId;
  }
  
  public function setAdPolicy(AdPolicy $adPolicy)
  {
    $this->adPolicy = $adPolicy;
  }
  
  public function getAdPolicy()
  {
    return $this->adPolicy;
  }
  
  public function setAdUrls($adUrls)
  {
    $this->adUrls = $adUrls;
  }
  
  public function getAdUrls()
  {
    return $this->adUrls;
  }
  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setAudioAd(AudioAd $audioAd)
  {
    $this->audioAd = $audioAd;
  }
  
  public function getAudioAd()
  {
    return $this->audioAd;
  }
  
  public function setBumperAd(BumperAd $bumperAd)
  {
    $this->bumperAd = $bumperAd;
  }
  
  public function getBumperAd()
  {
    return $this->bumperAd;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDisplayVideoSourceAd(DisplayVideoSourceAd $displayVideoSourceAd)
  {
    $this->displayVideoSourceAd = $displayVideoSourceAd;
  }
  
  public function getDisplayVideoSourceAd()
  {
    return $this->displayVideoSourceAd;
  }
  
  public function setEntityStatus($entityStatus)
  {
    $this->entityStatus = $entityStatus;
  }
  
  public function getEntityStatus()
  {
    return $this->entityStatus;
  }
  
  public function setInStreamAd(InStreamAd $inStreamAd)
  {
    $this->inStreamAd = $inStreamAd;
  }
  
  public function getInStreamAd()
  {
    return $this->inStreamAd;
  }
  
  public function setMastheadAd(MastheadAd $mastheadAd)
  {
    $this->mastheadAd = $mastheadAd;
  }
  
  public function getMastheadAd()
  {
    return $this->mastheadAd;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNonSkippableAd(NonSkippableAd $nonSkippableAd)
  {
    $this->nonSkippableAd = $nonSkippableAd;
  }
  
  public function getNonSkippableAd()
  {
    return $this->nonSkippableAd;
  }
  
  public function setVideoDiscoverAd(VideoDiscoveryAd $videoDiscoverAd)
  {
    $this->videoDiscoverAd = $videoDiscoverAd;
  }
  
  public function getVideoDiscoverAd()
  {
    return $this->videoDiscoverAd;
  }
  
  public function setVideoPerformanceAd(VideoPerformanceAd $videoPerformanceAd)
  {
    $this->videoPerformanceAd = $videoPerformanceAd;
  }
  
  public function getVideoPerformanceAd()
  {
    return $this->videoPerformanceAd;
  }
}


class_alias(AdGroupAd::class, 'Google_Service_DisplayVideo_AdGroupAd');
