<?php


namespace Google\Service\ShoppingContent;

class OrderLineItemReturnInfo extends \Google\Model
{
  
  public $daysToReturn;
  
  public $isReturnable;
  
  public $policyUrl;

  
  public function setDaysToReturn($daysToReturn)
  {
    $this->daysToReturn = $daysToReturn;
  }
  
  public function getDaysToReturn()
  {
    return $this->daysToReturn;
  }
  
  public function setIsReturnable($isReturnable)
  {
    $this->isReturnable = $isReturnable;
  }
  
  public function getIsReturnable()
  {
    return $this->isReturnable;
  }
  
  public function setPolicyUrl($policyUrl)
  {
    $this->policyUrl = $policyUrl;
  }
  
  public function getPolicyUrl()
  {
    return $this->policyUrl;
  }
}


class_alias(OrderLineItemReturnInfo::class, 'Google_Service_ShoppingContent_OrderLineItemReturnInfo');
