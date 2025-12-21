<?php


namespace Google\Service\ShoppingContent;

class OrdersCancelTestOrderByCustomerRequest extends \Google\Model
{
  
  public $reason;

  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(OrdersCancelTestOrderByCustomerRequest::class, 'Google_Service_ShoppingContent_OrdersCancelTestOrderByCustomerRequest');
