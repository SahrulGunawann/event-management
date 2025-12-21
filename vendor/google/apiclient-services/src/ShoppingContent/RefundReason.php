<?php


namespace Google\Service\ShoppingContent;

class RefundReason extends \Google\Model
{
  
  public $description;
  
  public $reasonCode;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setReasonCode($reasonCode)
  {
    $this->reasonCode = $reasonCode;
  }
  
  public function getReasonCode()
  {
    return $this->reasonCode;
  }
}


class_alias(RefundReason::class, 'Google_Service_ShoppingContent_RefundReason');
