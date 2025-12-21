<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1Subscription extends \Google\Collection
{
  protected $collection_key = 'promotions';
  protected $cancellationDetailsType = GoogleCloudPaymentsResellerSubscriptionV1SubscriptionCancellationDetails::class;
  protected $cancellationDetailsDataType = '';
  
  public $createTime;
  
  public $cycleEndTime;
  
  public $endUserEntitled;
  
  public $freeTrialEndTime;
  protected $lineItemsType = GoogleCloudPaymentsResellerSubscriptionV1SubscriptionLineItem::class;
  protected $lineItemsDataType = 'array';
  protected $migrationDetailsType = GoogleCloudPaymentsResellerSubscriptionV1SubscriptionMigrationDetails::class;
  protected $migrationDetailsDataType = '';
  
  public $name;
  
  public $partnerUserToken;
  
  public $processingState;
  
  public $products;
  protected $promotionSpecsType = GoogleCloudPaymentsResellerSubscriptionV1SubscriptionPromotionSpec::class;
  protected $promotionSpecsDataType = 'array';
  
  public $promotions;
  
  public $purchaseTime;
  
  public $redirectUri;
  
  public $renewalTime;
  protected $serviceLocationType = GoogleCloudPaymentsResellerSubscriptionV1Location::class;
  protected $serviceLocationDataType = '';
  
  public $state;
  
  public $updateTime;
  protected $upgradeDowngradeDetailsType = GoogleCloudPaymentsResellerSubscriptionV1SubscriptionUpgradeDowngradeDetails::class;
  protected $upgradeDowngradeDetailsDataType = '';

  
  public function setCancellationDetails(GoogleCloudPaymentsResellerSubscriptionV1SubscriptionCancellationDetails $cancellationDetails)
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
  
  public function setMigrationDetails(GoogleCloudPaymentsResellerSubscriptionV1SubscriptionMigrationDetails $migrationDetails)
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
  
  public function setServiceLocation(GoogleCloudPaymentsResellerSubscriptionV1Location $serviceLocation)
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
  
  public function setUpgradeDowngradeDetails(GoogleCloudPaymentsResellerSubscriptionV1SubscriptionUpgradeDowngradeDetails $upgradeDowngradeDetails)
  {
    $this->upgradeDowngradeDetails = $upgradeDowngradeDetails;
  }
  
  public function getUpgradeDowngradeDetails()
  {
    return $this->upgradeDowngradeDetails;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1Subscription::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1Subscription');
