<?php


namespace Google\Service\AndroidPublisher;

class SubscriptionPurchaseLineItem extends \Google\Model
{
  protected $autoRenewingPlanType = AutoRenewingPlan::class;
  protected $autoRenewingPlanDataType = '';
  protected $deferredItemRemovalType = DeferredItemRemoval::class;
  protected $deferredItemRemovalDataType = '';
  protected $deferredItemReplacementType = DeferredItemReplacement::class;
  protected $deferredItemReplacementDataType = '';
  
  public $expiryTime;
  protected $itemReplacementType = ItemReplacement::class;
  protected $itemReplacementDataType = '';
  
  public $latestSuccessfulOrderId;
  protected $offerDetailsType = OfferDetails::class;
  protected $offerDetailsDataType = '';
  protected $prepaidPlanType = PrepaidPlan::class;
  protected $prepaidPlanDataType = '';
  
  public $productId;
  protected $signupPromotionType = SignupPromotion::class;
  protected $signupPromotionDataType = '';

  
  public function setAutoRenewingPlan(AutoRenewingPlan $autoRenewingPlan)
  {
    $this->autoRenewingPlan = $autoRenewingPlan;
  }
  
  public function getAutoRenewingPlan()
  {
    return $this->autoRenewingPlan;
  }
  
  public function setDeferredItemRemoval(DeferredItemRemoval $deferredItemRemoval)
  {
    $this->deferredItemRemoval = $deferredItemRemoval;
  }
  
  public function getDeferredItemRemoval()
  {
    return $this->deferredItemRemoval;
  }
  
  public function setDeferredItemReplacement(DeferredItemReplacement $deferredItemReplacement)
  {
    $this->deferredItemReplacement = $deferredItemReplacement;
  }
  
  public function getDeferredItemReplacement()
  {
    return $this->deferredItemReplacement;
  }
  
  public function setExpiryTime($expiryTime)
  {
    $this->expiryTime = $expiryTime;
  }
  
  public function getExpiryTime()
  {
    return $this->expiryTime;
  }
  
  public function setItemReplacement(ItemReplacement $itemReplacement)
  {
    $this->itemReplacement = $itemReplacement;
  }
  
  public function getItemReplacement()
  {
    return $this->itemReplacement;
  }
  
  public function setLatestSuccessfulOrderId($latestSuccessfulOrderId)
  {
    $this->latestSuccessfulOrderId = $latestSuccessfulOrderId;
  }
  
  public function getLatestSuccessfulOrderId()
  {
    return $this->latestSuccessfulOrderId;
  }
  
  public function setOfferDetails(OfferDetails $offerDetails)
  {
    $this->offerDetails = $offerDetails;
  }
  
  public function getOfferDetails()
  {
    return $this->offerDetails;
  }
  
  public function setPrepaidPlan(PrepaidPlan $prepaidPlan)
  {
    $this->prepaidPlan = $prepaidPlan;
  }
  
  public function getPrepaidPlan()
  {
    return $this->prepaidPlan;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setSignupPromotion(SignupPromotion $signupPromotion)
  {
    $this->signupPromotion = $signupPromotion;
  }
  
  public function getSignupPromotion()
  {
    return $this->signupPromotion;
  }
}


class_alias(SubscriptionPurchaseLineItem::class, 'Google_Service_AndroidPublisher_SubscriptionPurchaseLineItem');
