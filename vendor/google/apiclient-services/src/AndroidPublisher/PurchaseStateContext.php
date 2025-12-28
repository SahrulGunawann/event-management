<?php


namespace Google\Service\AndroidPublisher;

class PurchaseStateContext extends \Google\Model
{
  
  public const PURCHASE_STATE_PURCHASE_STATE_UNSPECIFIED = 'PURCHASE_STATE_UNSPECIFIED';
  
  public const PURCHASE_STATE_PURCHASED = 'PURCHASED';
  
  public const PURCHASE_STATE_CANCELLED = 'CANCELLED';
  
  public const PURCHASE_STATE_PENDING = 'PENDING';
  
  public $purchaseState;

  
  public function setPurchaseState($purchaseState)
  {
    $this->purchaseState = $purchaseState;
  }
  
  public function getPurchaseState()
  {
    return $this->purchaseState;
  }
}


class_alias(PurchaseStateContext::class, 'Google_Service_AndroidPublisher_PurchaseStateContext');
