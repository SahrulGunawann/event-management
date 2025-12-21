<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategy extends \Google\Model
{
  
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
  
  public $id;
  protected $maximizeConversionValueType = GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyMaximizeConversionValue::class;
  protected $maximizeConversionValueDataType = '';
  protected $maximizeConversionsType = GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyMaximizeConversions::class;
  protected $maximizeConversionsDataType = '';
  
  public $name;
  
  public $ownerCustomerId;
  
  public $ownerDescriptiveName;
  
  public $resourceName;
  protected $targetCpaType = GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyTargetCpa::class;
  protected $targetCpaDataType = '';
  protected $targetImpressionShareType = GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyTargetImpressionShare::class;
  protected $targetImpressionShareDataType = '';
  protected $targetRoasType = GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyTargetRoas::class;
  protected $targetRoasDataType = '';
  protected $targetSpendType = GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyTargetSpend::class;
  protected $targetSpendDataType = '';
  
  public $type;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMaximizeConversionValue(GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyMaximizeConversionValue $maximizeConversionValue)
  {
    $this->maximizeConversionValue = $maximizeConversionValue;
  }
  
  public function getMaximizeConversionValue()
  {
    return $this->maximizeConversionValue;
  }
  
  public function setMaximizeConversions(GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyMaximizeConversions $maximizeConversions)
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
  
  public function setOwnerCustomerId($ownerCustomerId)
  {
    $this->ownerCustomerId = $ownerCustomerId;
  }
  
  public function getOwnerCustomerId()
  {
    return $this->ownerCustomerId;
  }
  
  public function setOwnerDescriptiveName($ownerDescriptiveName)
  {
    $this->ownerDescriptiveName = $ownerDescriptiveName;
  }
  
  public function getOwnerDescriptiveName()
  {
    return $this->ownerDescriptiveName;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setTargetCpa(GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyTargetCpa $targetCpa)
  {
    $this->targetCpa = $targetCpa;
  }
  
  public function getTargetCpa()
  {
    return $this->targetCpa;
  }
  
  public function setTargetImpressionShare(GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyTargetImpressionShare $targetImpressionShare)
  {
    $this->targetImpressionShare = $targetImpressionShare;
  }
  
  public function getTargetImpressionShare()
  {
    return $this->targetImpressionShare;
  }
  
  public function setTargetRoas(GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyTargetRoas $targetRoas)
  {
    $this->targetRoas = $targetRoas;
  }
  
  public function getTargetRoas()
  {
    return $this->targetRoas;
  }
  
  public function setTargetSpend(GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategyTargetSpend $targetSpend)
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


class_alias(GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategy::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesAccessibleBiddingStrategy');
