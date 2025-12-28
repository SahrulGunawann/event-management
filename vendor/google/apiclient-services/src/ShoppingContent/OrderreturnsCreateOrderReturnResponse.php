<?php


namespace Google\Service\ShoppingContent;

class OrderreturnsCreateOrderReturnResponse extends \Google\Model
{
  
  public $executionStatus;
  
  public $kind;
  protected $orderReturnType = MerchantOrderReturn::class;
  protected $orderReturnDataType = '';

  
  public function setExecutionStatus($executionStatus)
  {
    $this->executionStatus = $executionStatus;
  }
  
  public function getExecutionStatus()
  {
    return $this->executionStatus;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setOrderReturn(MerchantOrderReturn $orderReturn)
  {
    $this->orderReturn = $orderReturn;
  }
  
  public function getOrderReturn()
  {
    return $this->orderReturn;
  }
}


class_alias(OrderreturnsCreateOrderReturnResponse::class, 'Google_Service_ShoppingContent_OrderreturnsCreateOrderReturnResponse');
