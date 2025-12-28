<?php


namespace Google\Service\CloudCommercePartnerProcurementService;

class Entitlement extends \Google\Collection
{
  
  public const STATE_ENTITLEMENT_STATE_UNSPECIFIED = 'ENTITLEMENT_STATE_UNSPECIFIED';
  
  public const STATE_ENTITLEMENT_ACTIVATION_REQUESTED = 'ENTITLEMENT_ACTIVATION_REQUESTED';
  
  public const STATE_ENTITLEMENT_ACTIVE = 'ENTITLEMENT_ACTIVE';
  
  public const STATE_ENTITLEMENT_PENDING_CANCELLATION = 'ENTITLEMENT_PENDING_CANCELLATION';
  
  public const STATE_ENTITLEMENT_CANCELLED = 'ENTITLEMENT_CANCELLED';
  
  public const STATE_ENTITLEMENT_PENDING_PLAN_CHANGE = 'ENTITLEMENT_PENDING_PLAN_CHANGE';
  
  public const STATE_ENTITLEMENT_PENDING_PLAN_CHANGE_APPROVAL = 'ENTITLEMENT_PENDING_PLAN_CHANGE_APPROVAL';
  
  public const STATE_ENTITLEMENT_SUSPENDED = 'ENTITLEMENT_SUSPENDED';
  protected $collection_key = 'entitlementBenefitIds';
  
  public $account;
  
  public $cancellationReason;
  protected $consumersType = Consumer::class;
  protected $consumersDataType = 'array';
  
  public $createTime;
  
  public $entitlementBenefitIds;
  
  public $inputProperties;
  
  public $messageToUser;
  
  public $name;
  
  public $newOfferEndTime;
  
  public $newOfferStartTime;
  
  public $newPendingOffer;
  
  public $newPendingOfferDuration;
  
  public $newPendingPlan;
  
  public $offer;
  
  public $offerDuration;
  
  public $offerEndTime;
  
  public $orderId;
  
  public $plan;
  
  public $product;
  
  public $productExternalName;
  
  public $provider;
  
  public $quoteExternalName;
  
  public $state;
  
  public $subscriptionEndTime;
  
  public $updateTime;
  
  public $usageReportingId;

  
  public function setAccount($account)
  {
    $this->account = $account;
  }
  
  public function getAccount()
  {
    return $this->account;
  }
  
  public function setCancellationReason($cancellationReason)
  {
    $this->cancellationReason = $cancellationReason;
  }
  
  public function getCancellationReason()
  {
    return $this->cancellationReason;
  }
  
  public function setConsumers($consumers)
  {
    $this->consumers = $consumers;
  }
  
  public function getConsumers()
  {
    return $this->consumers;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEntitlementBenefitIds($entitlementBenefitIds)
  {
    $this->entitlementBenefitIds = $entitlementBenefitIds;
  }
  
  public function getEntitlementBenefitIds()
  {
    return $this->entitlementBenefitIds;
  }
  
  public function setInputProperties($inputProperties)
  {
    $this->inputProperties = $inputProperties;
  }
  
  public function getInputProperties()
  {
    return $this->inputProperties;
  }
  
  public function setMessageToUser($messageToUser)
  {
    $this->messageToUser = $messageToUser;
  }
  
  public function getMessageToUser()
  {
    return $this->messageToUser;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNewOfferEndTime($newOfferEndTime)
  {
    $this->newOfferEndTime = $newOfferEndTime;
  }
  
  public function getNewOfferEndTime()
  {
    return $this->newOfferEndTime;
  }
  
  public function setNewOfferStartTime($newOfferStartTime)
  {
    $this->newOfferStartTime = $newOfferStartTime;
  }
  
  public function getNewOfferStartTime()
  {
    return $this->newOfferStartTime;
  }
  
  public function setNewPendingOffer($newPendingOffer)
  {
    $this->newPendingOffer = $newPendingOffer;
  }
  
  public function getNewPendingOffer()
  {
    return $this->newPendingOffer;
  }
  
  public function setNewPendingOfferDuration($newPendingOfferDuration)
  {
    $this->newPendingOfferDuration = $newPendingOfferDuration;
  }
  
  public function getNewPendingOfferDuration()
  {
    return $this->newPendingOfferDuration;
  }
  
  public function setNewPendingPlan($newPendingPlan)
  {
    $this->newPendingPlan = $newPendingPlan;
  }
  
  public function getNewPendingPlan()
  {
    return $this->newPendingPlan;
  }
  
  public function setOffer($offer)
  {
    $this->offer = $offer;
  }
  
  public function getOffer()
  {
    return $this->offer;
  }
  
  public function setOfferDuration($offerDuration)
  {
    $this->offerDuration = $offerDuration;
  }
  
  public function getOfferDuration()
  {
    return $this->offerDuration;
  }
  
  public function setOfferEndTime($offerEndTime)
  {
    $this->offerEndTime = $offerEndTime;
  }
  
  public function getOfferEndTime()
  {
    return $this->offerEndTime;
  }
  
  public function setOrderId($orderId)
  {
    $this->orderId = $orderId;
  }
  
  public function getOrderId()
  {
    return $this->orderId;
  }
  
  public function setPlan($plan)
  {
    $this->plan = $plan;
  }
  
  public function getPlan()
  {
    return $this->plan;
  }
  
  public function setProduct($product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
  
  public function setProductExternalName($productExternalName)
  {
    $this->productExternalName = $productExternalName;
  }
  
  public function getProductExternalName()
  {
    return $this->productExternalName;
  }
  
  public function setProvider($provider)
  {
    $this->provider = $provider;
  }
  
  public function getProvider()
  {
    return $this->provider;
  }
  
  public function setQuoteExternalName($quoteExternalName)
  {
    $this->quoteExternalName = $quoteExternalName;
  }
  
  public function getQuoteExternalName()
  {
    return $this->quoteExternalName;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSubscriptionEndTime($subscriptionEndTime)
  {
    $this->subscriptionEndTime = $subscriptionEndTime;
  }
  
  public function getSubscriptionEndTime()
  {
    return $this->subscriptionEndTime;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUsageReportingId($usageReportingId)
  {
    $this->usageReportingId = $usageReportingId;
  }
  
  public function getUsageReportingId()
  {
    return $this->usageReportingId;
  }
}


class_alias(Entitlement::class, 'Google_Service_CloudCommercePartnerProcurementService_Entitlement');
