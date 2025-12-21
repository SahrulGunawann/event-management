<?php


namespace Google\Service\ShoppingContent;

class OrderinvoicesCreateChargeInvoiceResponse extends \Google\Model
{
  
  public $executionStatus;
  
  public $kind;

  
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
}


class_alias(OrderinvoicesCreateChargeInvoiceResponse::class, 'Google_Service_ShoppingContent_OrderinvoicesCreateChargeInvoiceResponse');
