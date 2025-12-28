<?php


namespace Google\Service\AndroidPublisher;

class ItemReplacement extends \Google\Model
{
  
  public const REPLACEMENT_MODE_REPLACEMENT_MODE_UNSPECIFIED = 'REPLACEMENT_MODE_UNSPECIFIED';
  
  public const REPLACEMENT_MODE_WITH_TIME_PRORATION = 'WITH_TIME_PRORATION';
  
  public const REPLACEMENT_MODE_CHARGE_PRORATED_PRICE = 'CHARGE_PRORATED_PRICE';
  
  public const REPLACEMENT_MODE_WITHOUT_PRORATION = 'WITHOUT_PRORATION';
  
  public const REPLACEMENT_MODE_CHARGE_FULL_PRICE = 'CHARGE_FULL_PRICE';
  
  public const REPLACEMENT_MODE_DEFERRED = 'DEFERRED';
  
  public const REPLACEMENT_MODE_KEEP_EXISTING = 'KEEP_EXISTING';
  
  public $basePlanId;
  
  public $offerId;
  
  public $productId;
  
  public $replacementMode;

  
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
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setReplacementMode($replacementMode)
  {
    $this->replacementMode = $replacementMode;
  }
  
  public function getReplacementMode()
  {
    return $this->replacementMode;
  }
}


class_alias(ItemReplacement::class, 'Google_Service_AndroidPublisher_ItemReplacement');
