<?php


namespace Google\Service\RealTimeBidding;

class Creative extends \Google\Collection
{
  
  public const CREATIVE_FORMAT_CREATIVE_FORMAT_UNSPECIFIED = 'CREATIVE_FORMAT_UNSPECIFIED';
  
  public const CREATIVE_FORMAT_HTML = 'HTML';
  
  public const CREATIVE_FORMAT_VIDEO = 'VIDEO';
  
  public const CREATIVE_FORMAT_NATIVE = 'NATIVE';
  protected $collection_key = 'restrictedCategories';
  
  public $accountId;
  
  public $adChoicesDestinationUrl;
  
  public $advertiserName;
  
  public $agencyId;
  
  public $apiUpdateTime;
  
  public $creativeFormat;
  
  public $creativeId;
  protected $creativeServingDecisionType = CreativeServingDecision::class;
  protected $creativeServingDecisionDataType = '';
  
  public $dealIds;
  
  public $declaredAttributes;
  
  public $declaredClickThroughUrls;
  
  public $declaredRestrictedCategories;
  
  public $declaredVendorIds;
  protected $htmlType = HtmlContent::class;
  protected $htmlDataType = '';
  
  public $impressionTrackingUrls;
  
  public $name;
  protected $nativeType = NativeContent::class;
  protected $nativeDataType = '';
  
  public $renderUrl;
  
  public $restrictedCategories;
  
  public $version;
  protected $videoType = VideoContent::class;
  protected $videoDataType = '';

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setAdChoicesDestinationUrl($adChoicesDestinationUrl)
  {
    $this->adChoicesDestinationUrl = $adChoicesDestinationUrl;
  }
  
  public function getAdChoicesDestinationUrl()
  {
    return $this->adChoicesDestinationUrl;
  }
  
  public function setAdvertiserName($advertiserName)
  {
    $this->advertiserName = $advertiserName;
  }
  
  public function getAdvertiserName()
  {
    return $this->advertiserName;
  }
  
  public function setAgencyId($agencyId)
  {
    $this->agencyId = $agencyId;
  }
  
  public function getAgencyId()
  {
    return $this->agencyId;
  }
  
  public function setApiUpdateTime($apiUpdateTime)
  {
    $this->apiUpdateTime = $apiUpdateTime;
  }
  
  public function getApiUpdateTime()
  {
    return $this->apiUpdateTime;
  }
  
  public function setCreativeFormat($creativeFormat)
  {
    $this->creativeFormat = $creativeFormat;
  }
  
  public function getCreativeFormat()
  {
    return $this->creativeFormat;
  }
  
  public function setCreativeId($creativeId)
  {
    $this->creativeId = $creativeId;
  }
  
  public function getCreativeId()
  {
    return $this->creativeId;
  }
  
  public function setCreativeServingDecision(CreativeServingDecision $creativeServingDecision)
  {
    $this->creativeServingDecision = $creativeServingDecision;
  }
  
  public function getCreativeServingDecision()
  {
    return $this->creativeServingDecision;
  }
  
  public function setDealIds($dealIds)
  {
    $this->dealIds = $dealIds;
  }
  
  public function getDealIds()
  {
    return $this->dealIds;
  }
  
  public function setDeclaredAttributes($declaredAttributes)
  {
    $this->declaredAttributes = $declaredAttributes;
  }
  
  public function getDeclaredAttributes()
  {
    return $this->declaredAttributes;
  }
  
  public function setDeclaredClickThroughUrls($declaredClickThroughUrls)
  {
    $this->declaredClickThroughUrls = $declaredClickThroughUrls;
  }
  
  public function getDeclaredClickThroughUrls()
  {
    return $this->declaredClickThroughUrls;
  }
  
  public function setDeclaredRestrictedCategories($declaredRestrictedCategories)
  {
    $this->declaredRestrictedCategories = $declaredRestrictedCategories;
  }
  
  public function getDeclaredRestrictedCategories()
  {
    return $this->declaredRestrictedCategories;
  }
  
  public function setDeclaredVendorIds($declaredVendorIds)
  {
    $this->declaredVendorIds = $declaredVendorIds;
  }
  
  public function getDeclaredVendorIds()
  {
    return $this->declaredVendorIds;
  }
  
  public function setHtml(HtmlContent $html)
  {
    $this->html = $html;
  }
  
  public function getHtml()
  {
    return $this->html;
  }
  
  public function setImpressionTrackingUrls($impressionTrackingUrls)
  {
    $this->impressionTrackingUrls = $impressionTrackingUrls;
  }
  
  public function getImpressionTrackingUrls()
  {
    return $this->impressionTrackingUrls;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNative(NativeContent $native)
  {
    $this->native = $native;
  }
  
  public function getNative()
  {
    return $this->native;
  }
  
  public function setRenderUrl($renderUrl)
  {
    $this->renderUrl = $renderUrl;
  }
  
  public function getRenderUrl()
  {
    return $this->renderUrl;
  }
  
  public function setRestrictedCategories($restrictedCategories)
  {
    $this->restrictedCategories = $restrictedCategories;
  }
  
  public function getRestrictedCategories()
  {
    return $this->restrictedCategories;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
  
  public function setVideo(VideoContent $video)
  {
    $this->video = $video;
  }
  
  public function getVideo()
  {
    return $this->video;
  }
}


class_alias(Creative::class, 'Google_Service_RealTimeBidding_Creative');
