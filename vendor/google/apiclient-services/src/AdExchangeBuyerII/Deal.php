<?php


namespace Google\Service\AdExchangeBuyerII;

class Deal extends \Google\Collection
{
  
  public const CREATIVE_PRE_APPROVAL_POLICY_CREATIVE_PRE_APPROVAL_POLICY_UNSPECIFIED = 'CREATIVE_PRE_APPROVAL_POLICY_UNSPECIFIED';
  
  public const CREATIVE_PRE_APPROVAL_POLICY_SELLER_PRE_APPROVAL_REQUIRED = 'SELLER_PRE_APPROVAL_REQUIRED';
  
  public const CREATIVE_PRE_APPROVAL_POLICY_SELLER_PRE_APPROVAL_NOT_REQUIRED = 'SELLER_PRE_APPROVAL_NOT_REQUIRED';
  
  public const CREATIVE_SAFE_FRAME_COMPATIBILITY_CREATIVE_SAFE_FRAME_COMPATIBILITY_UNSPECIFIED = 'CREATIVE_SAFE_FRAME_COMPATIBILITY_UNSPECIFIED';
  
  public const CREATIVE_SAFE_FRAME_COMPATIBILITY_COMPATIBLE = 'COMPATIBLE';
  
  public const CREATIVE_SAFE_FRAME_COMPATIBILITY_INCOMPATIBLE = 'INCOMPATIBLE';
  
  public const PROGRAMMATIC_CREATIVE_SOURCE_PROGRAMMATIC_CREATIVE_SOURCE_UNSPECIFIED = 'PROGRAMMATIC_CREATIVE_SOURCE_UNSPECIFIED';
  
  public const PROGRAMMATIC_CREATIVE_SOURCE_ADVERTISER = 'ADVERTISER';
  
  public const PROGRAMMATIC_CREATIVE_SOURCE_PUBLISHER = 'PUBLISHER';
  
  public const SYNDICATION_PRODUCT_SYNDICATION_PRODUCT_UNSPECIFIED = 'SYNDICATION_PRODUCT_UNSPECIFIED';
  
  public const SYNDICATION_PRODUCT_CONTENT = 'CONTENT';
  
  public const SYNDICATION_PRODUCT_MOBILE = 'MOBILE';
  
  public const SYNDICATION_PRODUCT_VIDEO = 'VIDEO';
  
  public const SYNDICATION_PRODUCT_GAMES = 'GAMES';
  protected $collection_key = 'targetingCriterion';
  
  public $availableEndTime;
  
  public $availableStartTime;
  protected $buyerPrivateDataType = PrivateData::class;
  protected $buyerPrivateDataDataType = '';
  
  public $createProductId;
  
  public $createProductRevision;
  
  public $createTime;
  
  public $creativePreApprovalPolicy;
  protected $creativeRestrictionsType = CreativeRestrictions::class;
  protected $creativeRestrictionsDataType = '';
  
  public $creativeSafeFrameCompatibility;
  
  public $dealId;
  protected $dealServingMetadataType = DealServingMetadata::class;
  protected $dealServingMetadataDataType = '';
  protected $dealTermsType = DealTerms::class;
  protected $dealTermsDataType = '';
  protected $deliveryControlType = DeliveryControl::class;
  protected $deliveryControlDataType = '';
  
  public $description;
  
  public $displayName;
  
  public $externalDealId;
  
  public $isSetupComplete;
  
  public $programmaticCreativeSource;
  
  public $proposalId;
  protected $sellerContactsType = ContactInformation::class;
  protected $sellerContactsDataType = 'array';
  
  public $syndicationProduct;
  protected $targetingType = MarketplaceTargeting::class;
  protected $targetingDataType = '';
  protected $targetingCriterionType = TargetingCriteria::class;
  protected $targetingCriterionDataType = 'array';
  
  public $updateTime;
  
  public $webPropertyCode;

  
  public function setAvailableEndTime($availableEndTime)
  {
    $this->availableEndTime = $availableEndTime;
  }
  
  public function getAvailableEndTime()
  {
    return $this->availableEndTime;
  }
  
  public function setAvailableStartTime($availableStartTime)
  {
    $this->availableStartTime = $availableStartTime;
  }
  
  public function getAvailableStartTime()
  {
    return $this->availableStartTime;
  }
  
  public function setBuyerPrivateData(PrivateData $buyerPrivateData)
  {
    $this->buyerPrivateData = $buyerPrivateData;
  }
  
  public function getBuyerPrivateData()
  {
    return $this->buyerPrivateData;
  }
  
  public function setCreateProductId($createProductId)
  {
    $this->createProductId = $createProductId;
  }
  
  public function getCreateProductId()
  {
    return $this->createProductId;
  }
  
  public function setCreateProductRevision($createProductRevision)
  {
    $this->createProductRevision = $createProductRevision;
  }
  
  public function getCreateProductRevision()
  {
    return $this->createProductRevision;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreativePreApprovalPolicy($creativePreApprovalPolicy)
  {
    $this->creativePreApprovalPolicy = $creativePreApprovalPolicy;
  }
  
  public function getCreativePreApprovalPolicy()
  {
    return $this->creativePreApprovalPolicy;
  }
  
  public function setCreativeRestrictions(CreativeRestrictions $creativeRestrictions)
  {
    $this->creativeRestrictions = $creativeRestrictions;
  }
  
  public function getCreativeRestrictions()
  {
    return $this->creativeRestrictions;
  }
  
  public function setCreativeSafeFrameCompatibility($creativeSafeFrameCompatibility)
  {
    $this->creativeSafeFrameCompatibility = $creativeSafeFrameCompatibility;
  }
  
  public function getCreativeSafeFrameCompatibility()
  {
    return $this->creativeSafeFrameCompatibility;
  }
  
  public function setDealId($dealId)
  {
    $this->dealId = $dealId;
  }
  
  public function getDealId()
  {
    return $this->dealId;
  }
  
  public function setDealServingMetadata(DealServingMetadata $dealServingMetadata)
  {
    $this->dealServingMetadata = $dealServingMetadata;
  }
  
  public function getDealServingMetadata()
  {
    return $this->dealServingMetadata;
  }
  
  public function setDealTerms(DealTerms $dealTerms)
  {
    $this->dealTerms = $dealTerms;
  }
  
  public function getDealTerms()
  {
    return $this->dealTerms;
  }
  
  public function setDeliveryControl(DeliveryControl $deliveryControl)
  {
    $this->deliveryControl = $deliveryControl;
  }
  
  public function getDeliveryControl()
  {
    return $this->deliveryControl;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExternalDealId($externalDealId)
  {
    $this->externalDealId = $externalDealId;
  }
  
  public function getExternalDealId()
  {
    return $this->externalDealId;
  }
  
  public function setIsSetupComplete($isSetupComplete)
  {
    $this->isSetupComplete = $isSetupComplete;
  }
  
  public function getIsSetupComplete()
  {
    return $this->isSetupComplete;
  }
  
  public function setProgrammaticCreativeSource($programmaticCreativeSource)
  {
    $this->programmaticCreativeSource = $programmaticCreativeSource;
  }
  
  public function getProgrammaticCreativeSource()
  {
    return $this->programmaticCreativeSource;
  }
  
  public function setProposalId($proposalId)
  {
    $this->proposalId = $proposalId;
  }
  
  public function getProposalId()
  {
    return $this->proposalId;
  }
  
  public function setSellerContacts($sellerContacts)
  {
    $this->sellerContacts = $sellerContacts;
  }
  
  public function getSellerContacts()
  {
    return $this->sellerContacts;
  }
  
  public function setSyndicationProduct($syndicationProduct)
  {
    $this->syndicationProduct = $syndicationProduct;
  }
  
  public function getSyndicationProduct()
  {
    return $this->syndicationProduct;
  }
  
  public function setTargeting(MarketplaceTargeting $targeting)
  {
    $this->targeting = $targeting;
  }
  
  public function getTargeting()
  {
    return $this->targeting;
  }
  
  public function setTargetingCriterion($targetingCriterion)
  {
    $this->targetingCriterion = $targetingCriterion;
  }
  
  public function getTargetingCriterion()
  {
    return $this->targetingCriterion;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setWebPropertyCode($webPropertyCode)
  {
    $this->webPropertyCode = $webPropertyCode;
  }
  
  public function getWebPropertyCode()
  {
    return $this->webPropertyCode;
  }
}


class_alias(Deal::class, 'Google_Service_AdExchangeBuyerII_Deal');
