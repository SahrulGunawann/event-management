<?php


namespace Google\Service\AndroidPublisher;

class OneTimeProductOffer extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_DRAFT = 'DRAFT';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_INACTIVE = 'INACTIVE';
  protected $collection_key = 'regionalPricingAndAvailabilityConfigs';
  protected $discountedOfferType = OneTimeProductDiscountedOffer::class;
  protected $discountedOfferDataType = '';
  
  public $offerId;
  protected $offerTagsType = OfferTag::class;
  protected $offerTagsDataType = 'array';
  
  public $packageName;
  protected $preOrderOfferType = OneTimeProductPreOrderOffer::class;
  protected $preOrderOfferDataType = '';
  
  public $productId;
  
  public $purchaseOptionId;
  protected $regionalPricingAndAvailabilityConfigsType = OneTimeProductOfferRegionalPricingAndAvailabilityConfig::class;
  protected $regionalPricingAndAvailabilityConfigsDataType = 'array';
  protected $regionsVersionType = RegionsVersion::class;
  protected $regionsVersionDataType = '';
  
  public $state;

  
  public function setDiscountedOffer(OneTimeProductDiscountedOffer $discountedOffer)
  {
    $this->discountedOffer = $discountedOffer;
  }
  
  public function getDiscountedOffer()
  {
    return $this->discountedOffer;
  }
  
  public function setOfferId($offerId)
  {
    $this->offerId = $offerId;
  }
  
  public function getOfferId()
  {
    return $this->offerId;
  }
  
  public function setOfferTags($offerTags)
  {
    $this->offerTags = $offerTags;
  }
  
  public function getOfferTags()
  {
    return $this->offerTags;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setPreOrderOffer(OneTimeProductPreOrderOffer $preOrderOffer)
  {
    $this->preOrderOffer = $preOrderOffer;
  }
  
  public function getPreOrderOffer()
  {
    return $this->preOrderOffer;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setPurchaseOptionId($purchaseOptionId)
  {
    $this->purchaseOptionId = $purchaseOptionId;
  }
  
  public function getPurchaseOptionId()
  {
    return $this->purchaseOptionId;
  }
  
  public function setRegionalPricingAndAvailabilityConfigs($regionalPricingAndAvailabilityConfigs)
  {
    $this->regionalPricingAndAvailabilityConfigs = $regionalPricingAndAvailabilityConfigs;
  }
  
  public function getRegionalPricingAndAvailabilityConfigs()
  {
    return $this->regionalPricingAndAvailabilityConfigs;
  }
  
  public function setRegionsVersion(RegionsVersion $regionsVersion)
  {
    $this->regionsVersion = $regionsVersion;
  }
  
  public function getRegionsVersion()
  {
    return $this->regionsVersion;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(OneTimeProductOffer::class, 'Google_Service_AndroidPublisher_OneTimeProductOffer');
