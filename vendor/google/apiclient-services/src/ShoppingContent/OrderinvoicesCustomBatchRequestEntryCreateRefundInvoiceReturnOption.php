<?php


namespace Google\Service\ShoppingContent;

class OrderinvoicesCustomBatchRequestEntryCreateRefundInvoiceReturnOption extends \Google\Model
{
  
  public $description;
  
  public $reason;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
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


class_alias(OrderinvoicesCustomBatchRequestEntryCreateRefundInvoiceReturnOption::class, 'Google_Service_ShoppingContent_OrderinvoicesCustomBatchRequestEntryCreateRefundInvoiceReturnOption');
