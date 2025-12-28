<?php


namespace Google\Service\ShoppingContent;

class LiaOnDisplayToOrderSettings extends \Google\Model
{
  
  public $shippingCostPolicyUrl;
  
  public $status;

  
  public function setShippingCostPolicyUrl($shippingCostPolicyUrl)
  {
    $this->shippingCostPolicyUrl = $shippingCostPolicyUrl;
  }
  
  public function getShippingCostPolicyUrl()
  {
    return $this->shippingCostPolicyUrl;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(LiaOnDisplayToOrderSettings::class, 'Google_Service_ShoppingContent_LiaOnDisplayToOrderSettings');
