<?php


namespace Google\Service\AndroidEnterprise;

class Entitlement extends \Google\Model
{
  public const REASON_free = 'free';
  public const REASON_groupLicense = 'groupLicense';
  public const REASON_userPurchase = 'userPurchase';
  
  public $productId;
  
  public $reason;

  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(Entitlement::class, 'Google_Service_AndroidEnterprise_Entitlement');
