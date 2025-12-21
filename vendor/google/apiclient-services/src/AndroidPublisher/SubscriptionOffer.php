<?php


namespace Google\Service\AndroidPublisher;

class SubscriptionOffer extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_DRAFT = 'DRAFT';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_INACTIVE = 'INACTIVE';
  protected $collection_key = 'regionalConfigs';
  
  public $basePlanId;
  
  public $offerId;
  protected $offerTagsType = OfferTag::class;
  protected $offerTagsDataType = 'array';
  protected $otherRegionsConfigType = OtherRegionsSubscriptionOfferConfig::class;
  protected $otherRegionsConfigDataType = '';
  
  public $packageName;
  protected $phasesType = SubscriptionOfferPhase::class;
  protected $phasesDataType = 'array';
  
  public $productId;
  protected $regionalConfigsType = RegionalSubscriptionOfferConfig::class;
  protected $regionalConfigsDataType = 'array';
  
  public $state;
  protected $targetingType = SubscriptionOfferTargeting::class;
  protected $targetingDataType = '';

  
  public function setBasePlanId($basePlanId)
  {
    $this->basePlanId = $basePlanId;
  }
  
  public function getBasePlanId()
  {
    return $this->basePlanId;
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
  
  public function setOtherRegionsConfig(OtherRegionsSubscriptionOfferConfig $otherRegionsConfig)
  {
    $this->otherRegionsConfig = $otherRegionsConfig;
  }
  
  public function getOtherRegionsConfig()
  {
    return $this->otherRegionsConfig;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setPhases($phases)
  {
    $this->phases = $phases;
  }
  
  public function getPhases()
  {
    return $this->phases;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setRegionalConfigs($regionalConfigs)
  {
    $this->regionalConfigs = $regionalConfigs;
  }
  
  public function getRegionalConfigs()
  {
    return $this->regionalConfigs;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTargeting(SubscriptionOfferTargeting $targeting)
  {
    $this->targeting = $targeting;
  }
  
  public function getTargeting()
  {
    return $this->targeting;
  }
}


class_alias(SubscriptionOffer::class, 'Google_Service_AndroidPublisher_SubscriptionOffer');
