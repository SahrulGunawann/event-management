<?php


namespace Google\Service\Dfareporting;

class EventTag extends \Google\Collection
{
  
  public const SITE_FILTER_TYPE_ALLOWLIST = 'ALLOWLIST';
  
  public const SITE_FILTER_TYPE_BLOCKLIST = 'BLOCKLIST';
  public const STATUS_ENABLED = 'ENABLED';
  public const STATUS_DISABLED = 'DISABLED';
  
  public const TYPE_IMPRESSION_IMAGE_EVENT_TAG = 'IMPRESSION_IMAGE_EVENT_TAG';
  
  public const TYPE_IMPRESSION_JAVASCRIPT_EVENT_TAG = 'IMPRESSION_JAVASCRIPT_EVENT_TAG';
  
  public const TYPE_CLICK_THROUGH_EVENT_TAG = 'CLICK_THROUGH_EVENT_TAG';
  protected $collection_key = 'siteIds';
  
  public $accountId;
  
  public $advertiserId;
  protected $advertiserIdDimensionValueType = DimensionValue::class;
  protected $advertiserIdDimensionValueDataType = '';
  
  public $campaignId;
  protected $campaignIdDimensionValueType = DimensionValue::class;
  protected $campaignIdDimensionValueDataType = '';
  
  public $enabledByDefault;
  
  public $excludeFromAdxRequests;
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $siteFilterType;
  
  public $siteIds;
  
  public $sslCompliant;
  
  public $status;
  
  public $subaccountId;
  
  public $type;
  
  public $url;
  
  public $urlEscapeLevels;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setAdvertiserIdDimensionValue(DimensionValue $advertiserIdDimensionValue)
  {
    $this->advertiserIdDimensionValue = $advertiserIdDimensionValue;
  }
  
  public function getAdvertiserIdDimensionValue()
  {
    return $this->advertiserIdDimensionValue;
  }
  
  public function setCampaignId($campaignId)
  {
    $this->campaignId = $campaignId;
  }
  
  public function getCampaignId()
  {
    return $this->campaignId;
  }
  
  public function setCampaignIdDimensionValue(DimensionValue $campaignIdDimensionValue)
  {
    $this->campaignIdDimensionValue = $campaignIdDimensionValue;
  }
  
  public function getCampaignIdDimensionValue()
  {
    return $this->campaignIdDimensionValue;
  }
  
  public function setEnabledByDefault($enabledByDefault)
  {
    $this->enabledByDefault = $enabledByDefault;
  }
  
  public function getEnabledByDefault()
  {
    return $this->enabledByDefault;
  }
  
  public function setExcludeFromAdxRequests($excludeFromAdxRequests)
  {
    $this->excludeFromAdxRequests = $excludeFromAdxRequests;
  }
  
  public function getExcludeFromAdxRequests()
  {
    return $this->excludeFromAdxRequests;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSiteFilterType($siteFilterType)
  {
    $this->siteFilterType = $siteFilterType;
  }
  
  public function getSiteFilterType()
  {
    return $this->siteFilterType;
  }
  
  public function setSiteIds($siteIds)
  {
    $this->siteIds = $siteIds;
  }
  
  public function getSiteIds()
  {
    return $this->siteIds;
  }
  
  public function setSslCompliant($sslCompliant)
  {
    $this->sslCompliant = $sslCompliant;
  }
  
  public function getSslCompliant()
  {
    return $this->sslCompliant;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSubaccountId($subaccountId)
  {
    $this->subaccountId = $subaccountId;
  }
  
  public function getSubaccountId()
  {
    return $this->subaccountId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
  
  public function setUrlEscapeLevels($urlEscapeLevels)
  {
    $this->urlEscapeLevels = $urlEscapeLevels;
  }
  
  public function getUrlEscapeLevels()
  {
    return $this->urlEscapeLevels;
  }
}


class_alias(EventTag::class, 'Google_Service_Dfareporting_EventTag');
