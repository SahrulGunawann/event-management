<?php


namespace Google\Service\AndroidPublisher;

class VoidedPurchase extends \Google\Model
{
  
  public $kind;
  
  public $orderId;
  
  public $purchaseTimeMillis;
  
  public $purchaseToken;
  
  public $voidedQuantity;
  
  public $voidedReason;
  
  public $voidedSource;
  
  public $voidedTimeMillis;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setOrderId($orderId)
  {
    $this->orderId = $orderId;
  }
  
  public function getOrderId()
  {
    return $this->orderId;
  }
  
  public function setPurchaseTimeMillis($purchaseTimeMillis)
  {
    $this->purchaseTimeMillis = $purchaseTimeMillis;
  }
  
  public function getPurchaseTimeMillis()
  {
    return $this->purchaseTimeMillis;
  }
  
  public function setPurchaseToken($purchaseToken)
  {
    $this->purchaseToken = $purchaseToken;
  }
  
  public function getPurchaseToken()
  {
    return $this->purchaseToken;
  }
  
  public function setVoidedQuantity($voidedQuantity)
  {
    $this->voidedQuantity = $voidedQuantity;
  }
  
  public function getVoidedQuantity()
  {
    return $this->voidedQuantity;
  }
  
  public function setVoidedReason($voidedReason)
  {
    $this->voidedReason = $voidedReason;
  }
  
  public function getVoidedReason()
  {
    return $this->voidedReason;
  }
  
  public function setVoidedSource($voidedSource)
  {
    $this->voidedSource = $voidedSource;
  }
  
  public function getVoidedSource()
  {
    return $this->voidedSource;
  }
  
  public function setVoidedTimeMillis($voidedTimeMillis)
  {
    $this->voidedTimeMillis = $voidedTimeMillis;
  }
  
  public function getVoidedTimeMillis()
  {
    return $this->voidedTimeMillis;
  }
}


class_alias(VoidedPurchase::class, 'Google_Service_AndroidPublisher_VoidedPurchase');
