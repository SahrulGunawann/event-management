<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesBiddingStrategy extends \Google\Model
{
  
  public const STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ENABLED = 'ENABLED';
  
  public const STATUS_REMOVED = 'REMOVED';
  
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_COMMISSION = 'COMMISSION';
  
  public const TYPE_ENHANCED_CPC = 'ENHANCED_CPC';
  
  public const TYPE_INVALID = 'INVALID';
  
  public const TYPE_MANUAL_CPA = 'MANUAL_CPA';
  
  public const TYPE_MANUAL_CPC = 'MANUAL_CPC';
  
  public const TYPE_MANUAL_CPM = 'MANUAL_CPM';
  
  public const TYPE_MANUAL_CPV = 'MANUAL_CPV';
  
  public const TYPE_MAXIMIZE_CONVERSIONS = 'MAXIMIZE_CONVERSIONS';
  
  public const TYPE_MAXIMIZE_CONVERSION_VALUE = 'MAXIMIZE_CONVERSION_VALUE';
  
  public const TYPE_PAGE_ONE_PROMOTED = 'PAGE_ONE_PROMOTED';
  
  public const TYPE_PERCENT_CPC = 'PERCENT_CPC';
  
  public const TYPE_TARGET_CPA = 'TARGET_CPA';
  
  public const TYPE_TARGET_CPM = 'TARGET_CPM';
  
  public const TYPE_TARGET_IMPRESSION_SHARE = 'TARGET_IMPRESSION_SHARE';
  
  public const TYPE_TARGET_OUTRANK_SHARE = 'TARGET_OUTRANK_SHARE';
  
  public const TYPE_TARGET_ROAS = 'TARGET_ROAS';
  
  public const TYPE_TARGET_SPEND = 'TARGET_SPEND';
  
  public $campaignCount;
  
  public $currencyCode;
  
  public $effectiveCurrencyCode;
  protected $enhancedCpcType = GoogleAdsSearchads360V0CommonEnhancedCpc::class;
  protected $enhancedCpcDataType = '';
  
  public $id;
  protected $maximizeConversionValueType = GoogleAdsSearchads360V0CommonMaximizeConversionValue::class;
  protected $maximizeConversionValueDataType = '';
  protected $maximizeConversionsType = GoogleAdsSearchads360V0CommonMaximizeConversions::class;
  protected $maximizeConversionsDataType = '';
  
  public $name;
  
  public $nonRemovedCampaignCount;
  
  public $resourceName;
  
  public $status;
  protected $targetCpaType = GoogleAdsSearchads360V0CommonTargetCpa::class;
  protected $targetCpaDataType = '';
  protected $targetImpressionShareType = GoogleAdsSearchads360V0CommonTargetImpressionShare::class;
  protected $targetImpressionShareDataType = '';
  protected $targetOutrankShareType = GoogleAdsSearchads360V0CommonTargetOutrankShare::class;
  protected $targetOutrankShareDataType = '';
  protected $targetRoasType = GoogleAdsSearchads360V0CommonTargetRoas::class;
  protected $targetRoasDataType = '';
  protected $targetSpendType = GoogleAdsSearchads360V0CommonTargetSpend::class;
  protected $targetSpendDataType = '';
  
  public $type;

  
  public function setCampaignCount($campaignCount)
  {
    $this->campaignCount = $campaignCount;
  }
  
  public function getCampaignCount()
  {
    return $this->campaignCount;
  }
  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setEffectiveCurrencyCode($effectiveCurrencyCode)
  {
    $this->effectiveCurrencyCode = $effectiveCurrencyCode;
  }
  
  public function getEffectiveCurrencyCode()
  {
    return $this->effectiveCurrencyCode;
  }
  
  public function setEnhancedCpc(GoogleAdsSearchads360V0CommonEnhancedCpc $enhancedCpc)
  {
    $this->enhancedCpc = $enhancedCpc;
  }
  
  public function getEnhancedCpc()
  {
    return $this->enhancedCpc;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMaximizeConversionValue(GoogleAdsSearchads360V0CommonMaximizeConversionValue $maximizeConversionValue)
  {
    $this->maximizeConversionValue = $maximizeConversionValue;
  }
  
  public function getMaximizeConversionValue()
  {
    return $this->maximizeConversionValue;
  }
  
  public function setMaximizeConversions(GoogleAdsSearchads360V0CommonMaximizeConversions $maximizeConversions)
  {
    $this->maximizeConversions = $maximizeConversions;
  }
  
  public function getMaximizeConversions()
  {
    return $this->maximizeConversions;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNonRemovedCampaignCount($nonRemovedCampaignCount)
  {
    $this->nonRemovedCampaignCount = $nonRemovedCampaignCount;
  }
  
  public function getNonRemovedCampaignCount()
  {
    return $this->nonRemovedCampaignCount;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTargetCpa(GoogleAdsSearchads360V0CommonTargetCpa $targetCpa)
  {
    $this->targetCpa = $targetCpa;
  }
  
  public function getTargetCpa()
  {
    return $this->targetCpa;
  }
  
  public function setTargetImpressionShare(GoogleAdsSearchads360V0CommonTargetImpressionShare $targetImpressionShare)
  {
    $this->targetImpressionShare = $targetImpressionShare;
  }
  
  public function getTargetImpressionShare()
  {
    return $this->targetImpressionShare;
  }
  
  public function setTargetOutrankShare(GoogleAdsSearchads360V0CommonTargetOutrankShare $targetOutrankShare)
  {
    $this->targetOutrankShare = $targetOutrankShare;
  }
  
  public function getTargetOutrankShare()
  {
    return $this->targetOutrankShare;
  }
  
  public function setTargetRoas(GoogleAdsSearchads360V0CommonTargetRoas $targetRoas)
  {
    $this->targetRoas = $targetRoas;
  }
  
  public function getTargetRoas()
  {
    return $this->targetRoas;
  }
  
  public function setTargetSpend(GoogleAdsSearchads360V0CommonTargetSpend $targetSpend)
  {
    $this->targetSpend = $targetSpend;
  }
  
  public function getTargetSpend()
  {
    return $this->targetSpend;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesBiddingStrategy::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesBiddingStrategy');
