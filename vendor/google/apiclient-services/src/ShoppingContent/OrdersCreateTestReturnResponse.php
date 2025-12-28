<?php


namespace Google\Service\ShoppingContent;

class OrdersCreateTestReturnResponse extends \Google\Model
{
  
  public $kind;
  
  public $returnId;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setReturnId($returnId)
  {
    $this->returnId = $returnId;
  }
  
  public function getReturnId()
  {
    return $this->returnId;
  }
}


class_alias(OrdersCreateTestReturnResponse::class, 'Google_Service_ShoppingContent_OrdersCreateTestReturnResponse');
