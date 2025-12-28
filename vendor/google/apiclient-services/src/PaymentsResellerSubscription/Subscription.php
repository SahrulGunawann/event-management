<?php


namespace Google\Service\PaymentsResellerSubscription;

class Subscription extends \Google\Collection
{
  
  public const PROCESSING_STATE_PROCESSING_STATE_UNSPECIFIED = 'PROCESSING_STATE_UNSPECIFIED';
  
  public const PROCESSING_STATE_PROCESSING_STATE_CANCELLING = 'PROCESSING_STATE_CANCELLING';
  
  public const PROCESSING_STATE_PROCESSING_STATE_RECURRING = 'PROCESSING_STATE_RECURRING';
  
  public const PROCESSING_STATE_PROCESSING_STATE_RESUMING = 'PROCESSING_STATE_RESUMING';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STATE_CREATED = 'STATE_CREATED';
  
  public const STATE_STATE_ACTIVE = 'STATE_ACTIVE';
  
  public const STATE_STATE_CANCELLED = 'STATE_CANCELLED';
  
  public const STATE_STATE_IN_GRACE_PERIOD = 'STATE_IN_GRACE_PERIOD';
  
  public const STATE_STATE_CANCEL_AT_END_OF_CYCLE = 'STATE_CANCEL_AT_END_OF_CYCLE';
  
  public const STATE_STATE_SUSPENDED = 'STATE_SUSPENDED';
  protected $collection_key = 'promotions';
  protected $cancellationDetailsType = SubscriptionCancellationDetails::class;
  protected $cancellationDetailsDataType = '';
  
  public $createTime;
  
  public $cycleEndTime;
  
  public $endUserEntitled;
  
  public $freeTrialEndTime;
  protected $lineItemsType = SubscriptionLineItem::class;
  protected $lineItemsDataType = 'array';
  protected $migrationDetailsType = SubscriptionMigrationDetails::class;
  protected $migrationDetailsDataType = '';
  
  public $name;
  
  public $partnerUserToken;
  
  public $processingState;
  
  public $products;
  protected $promotionSpecsType = SubscriptionPromotionSpec::class;
  protected $promotionSpecsDataType = 'array';
  
  public $promotions;
  
  public $purchaseTime;
  
  public $redirectUri;
  
  public $renewalTime;
  protected $serviceLocationType = Location::class;
  protected $serviceLocationDataType = '';
  
  public $state;
  
  public $updateTime;
  protected $upgradeDowngradeDetailsType = SubscriptionUpgradeDowngradeDetails::class;
  protected $upgradeDowngradeDetailsDataType = '';

  
  public function setCancellationDetails(SubscriptionCancellationDetails $cancellationDetails)
  {
    $this->cancellationDetails = $cancellationDetails;
  }
  
  public function getCancellationDetails()
  {
    return $this->cancellationDetails;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCycleEndTime($cycleEndTime)
  {
    $this->cycleEndTime = $cycleEndTime;
  }
  
  public function getCycleEndTime()
  {
    return $this->cycleEndTime;
  }
  
  public function setEndUserEntitled($endUserEntitled)
  {
    $this->endUserEntitled = $endUserEntitled;
  }
  
  public function getEndUserEntitled()
  {
    return $this->endUserEntitled;
  }
  
  public function setFreeTrialEndTime($freeTrialEndTime)
  {
    $this->freeTrialEndTime = $freeTrialEndTime;
  }
  
  public function getFreeTrialEndTime()
  {
    return $this->freeTrialEndTime;
  }
  
  public function setLineItems($lineItems)
  {
    $this->lineItems = $lineItems;
  }
  
  public function getLineItems()
  {
    return $this->lineItems;
  }
  
  public function setMigrationDetails(SubscriptionMigrationDetails $migrationDetails)
  {
    $this->migrationDetails = $migrationDetails;
  }
  
  public function getMigrationDetails()
  {
    return $this->migrationDetails;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPartnerUserToken($partnerUserToken)
  {
    $this->partnerUserToken = $partnerUserToken;
  }
  
  public function getPartnerUserToken()
  {
    return $this->partnerUserToken;
  }
  
  public function setProcessingState($processingState)
  {
    $this->processingState = $processingState;
  }
  
  public function getProcessingState()
  {
    return $this->processingState;
  }
  
  public function setProducts($products)
  {
    $this->products = $products;
  }
  
  public function getProducts()
  {
    return $this->products;
  }
  
  public function setPromotionSpecs($promotionSpecs)
  {
    $this->promotionSpecs = $promotionSpecs;
  }
  
  public function getPromotionSpecs()
  {
    return $this->promotionSpecs;
  }
  
  public function setPromotions($promotions)
  {
    $this->promotions = $promotions;
  }
  
  public function getPromotions()
  {
    return $this->promotions;
  }
  
  public function setPurchaseTime($purchaseTime)
  {
    $this->purchaseTime = $purchaseTime;
  }
  
  public function getPurchaseTime()
  {
    return $this->purchaseTime;
  }
  
  public function setRedirectUri($redirectUri)
  {
    $this->redirectUri = $redirectUri;
  }
  
  public function getRedirectUri()
  {
    return $this->redirectUri;
  }
  
  public function setRenewalTime($renewalTime)
  {
    $this->renewalTime = $renewalTime;
  }
  
  public function getRenewalTime()
  {
    return $this->renewalTime;
  }
  
  public function setServiceLocation(Location $serviceLocation)
  {
    $this->serviceLocation = $serviceLocation;
  }
  
  public function getServiceLocation()
  {
    return $this->serviceLocation;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUpgradeDowngradeDetails(SubscriptionUpgradeDowngradeDetails $upgradeDowngradeDetails)
  {
    $this->upgradeDowngradeDetails = $upgradeDowngradeDetails;
  }
  
  public function getUpgradeDowngradeDetails()
  {
    return $this->upgradeDowngradeDetails;
  }
}


class_alias(Subscription::class, 'Google_Service_PaymentsResellerSubscription_Subscription');
