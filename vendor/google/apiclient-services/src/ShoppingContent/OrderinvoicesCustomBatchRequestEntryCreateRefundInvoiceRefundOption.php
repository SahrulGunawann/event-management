<?php


namespace Google\Service\ShoppingContent;

class OrderinvoicesCustomBatchRequestEntryCreateRefundInvoiceRefundOption extends \Google\Model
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


class_alias(OrderinvoicesCustomBatchRequestEntryCreateRefundInvoiceRefundOption::class, 'Google_Service_ShoppingContent_OrderinvoicesCustomBatchRequestEntryCreateRefundInvoiceRefundOption');
