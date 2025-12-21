<?php


namespace Google\Service\AndroidPublisher;

class SubscriptionPurchaseV2 extends \Google\Collection
{
  
  public const ACKNOWLEDGEMENT_STATE_ACKNOWLEDGEMENT_STATE_UNSPECIFIED = 'ACKNOWLEDGEMENT_STATE_UNSPECIFIED';
  
  public const ACKNOWLEDGEMENT_STATE_ACKNOWLEDGEMENT_STATE_PENDING = 'ACKNOWLEDGEMENT_STATE_PENDING';
  
  public const ACKNOWLEDGEMENT_STATE_ACKNOWLEDGEMENT_STATE_ACKNOWLEDGED = 'ACKNOWLEDGEMENT_STATE_ACKNOWLEDGED';
  
  public const SUBSCRIPTION_STATE_SUBSCRIPTION_STATE_UNSPECIFIED = 'SUBSCRIPTION_STATE_UNSPECIFIED';
  
  public const SUBSCRIPTION_STATE_SUBSCRIPTION_STATE_PENDING = 'SUBSCRIPTION_STATE_PENDING';
  
  public const SUBSCRIPTION_STATE_SUBSCRIPTION_STATE_ACTIVE = 'SUBSCRIPTION_STATE_ACTIVE';
  
  public const SUBSCRIPTION_STATE_SUBSCRIPTION_STATE_PAUSED = 'SUBSCRIPTION_STATE_PAUSED';
  
  public const SUBSCRIPTION_STATE_SUBSCRIPTION_STATE_IN_GRACE_PERIOD = 'SUBSCRIPTION_STATE_IN_GRACE_PERIOD';
  
  public const SUBSCRIPTION_STATE_SUBSCRIPTION_STATE_ON_HOLD = 'SUBSCRIPTION_STATE_ON_HOLD';
  
  public const SUBSCRIPTION_STATE_SUBSCRIPTION_STATE_CANCELED = 'SUBSCRIPTION_STATE_CANCELED';
  
  public const SUBSCRIPTION_STATE_SUBSCRIPTION_STATE_EXPIRED = 'SUBSCRIPTION_STATE_EXPIRED';
  
  public const SUBSCRIPTION_STATE_SUBSCRIPTION_STATE_PENDING_PURCHASE_CANCELED = 'SUBSCRIPTION_STATE_PENDING_PURCHASE_CANCELED';
  protected $collection_key = 'lineItems';
  
  public $acknowledgementState;
  protected $canceledStateContextType = CanceledStateContext::class;
  protected $canceledStateContextDataType = '';
  protected $externalAccountIdentifiersType = ExternalAccountIdentifiers::class;
  protected $externalAccountIdentifiersDataType = '';
  
  public $kind;
  
  public $latestOrderId;
  protected $lineItemsType = SubscriptionPurchaseLineItem::class;
  protected $lineItemsDataType = 'array';
  
  public $linkedPurchaseToken;
  protected $outOfAppPurchaseContextType = OutOfAppPurchaseContext::class;
  protected $outOfAppPurchaseContextDataType = '';
  protected $pausedStateContextType = PausedStateContext::class;
  protected $pausedStateContextDataType = '';
  
  public $regionCode;
  
  public $startTime;
  protected $subscribeWithGoogleInfoType = SubscribeWithGoogleInfo::class;
  protected $subscribeWithGoogleInfoDataType = '';
  
  public $subscriptionState;
  protected $testPurchaseType = TestPurchase::class;
  protected $testPurchaseDataType = '';

  
  public function setAcknowledgementState($acknowledgementState)
  {
    $this->acknowledgementState = $acknowledgementState;
  }
  
  public function getAcknowledgementState()
  {
    return $this->acknowledgementState;
  }
  
  public function setCanceledStateContext(CanceledStateContext $canceledStateContext)
  {
    $this->canceledStateContext = $canceledStateContext;
  }
  
  public function getCanceledStateContext()
  {
    return $this->canceledStateContext;
  }
  
  public function setExternalAccountIdentifiers(ExternalAccountIdentifiers $externalAccountIdentifiers)
  {
    $this->externalAccountIdentifiers = $externalAccountIdentifiers;
  }
  
  public function getExternalAccountIdentifiers()
  {
    return $this->externalAccountIdentifiers;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLatestOrderId($latestOrderId)
  {
    $this->latestOrderId = $latestOrderId;
  }
  
  public function getLatestOrderId()
  {
    return $this->latestOrderId;
  }
  
  public function setLineItems($lineItems)
  {
    $this->lineItems = $lineItems;
  }
  
  public function getLineItems()
  {
    return $this->lineItems;
  }
  
  public function setLinkedPurchaseToken($linkedPurchaseToken)
  {
    $this->linkedPurchaseToken = $linkedPurchaseToken;
  }
  
  public function getLinkedPurchaseToken()
  {
    return $this->linkedPurchaseToken;
  }
  
  public function setOutOfAppPurchaseContext(OutOfAppPurchaseContext $outOfAppPurchaseContext)
  {
    $this->outOfAppPurchaseContext = $outOfAppPurchaseContext;
  }
  
  public function getOutOfAppPurchaseContext()
  {
    return $this->outOfAppPurchaseContext;
  }
  
  public function setPausedStateContext(PausedStateContext $pausedStateContext)
  {
    $this->pausedStateContext = $pausedStateContext;
  }
  
  public function getPausedStateContext()
  {
    return $this->pausedStateContext;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setSubscribeWithGoogleInfo(SubscribeWithGoogleInfo $subscribeWithGoogleInfo)
  {
    $this->subscribeWithGoogleInfo = $subscribeWithGoogleInfo;
  }
  
  public function getSubscribeWithGoogleInfo()
  {
    return $this->subscribeWithGoogleInfo;
  }
  
  public function setSubscriptionState($subscriptionState)
  {
    $this->subscriptionState = $subscriptionState;
  }
  
  public function getSubscriptionState()
  {
    return $this->subscriptionState;
  }
  
  public function setTestPurchase(TestPurchase $testPurchase)
  {
    $this->testPurchase = $testPurchase;
  }
  
  public function getTestPurchase()
  {
    return $this->testPurchase;
  }
}


class_alias(SubscriptionPurchaseV2::class, 'Google_Service_AndroidPublisher_SubscriptionPurchaseV2');
