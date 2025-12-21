<?php


namespace Google\Service\ShoppingContent;

class OrderinvoicesCreateRefundInvoiceRequest extends \Google\Collection
{
  protected $collection_key = 'shipmentInvoices';
  
  public $invoiceId;
  
  public $operationId;
  protected $refundOnlyOptionType = OrderinvoicesCustomBatchRequestEntryCreateRefundInvoiceRefundOption::class;
  protected $refundOnlyOptionDataType = '';
  protected $returnOptionType = OrderinvoicesCustomBatchRequestEntryCreateRefundInvoiceReturnOption::class;
  protected $returnOptionDataType = '';
  protected $shipmentInvoicesType = ShipmentInvoice::class;
  protected $shipmentInvoicesDataType = 'array';

  
  public function setInvoiceId($invoiceId)
  {
    $this->invoiceId = $invoiceId;
  }
  
  public function getInvoiceId()
  {
    return $this->invoiceId;
  }
  
  public function setOperationId($operationId)
  {
    $this->operationId = $operationId;
  }
  
  public function getOperationId()
  {
    return $this->operationId;
  }
  
  public function setRefundOnlyOption(OrderinvoicesCustomBatchRequestEntryCreateRefundInvoiceRefundOption $refundOnlyOption)
  {
    $this->refundOnlyOption = $refundOnlyOption;
  }
  
  public function getRefundOnlyOption()
  {
    return $this->refundOnlyOption;
  }
  
  public function setReturnOption(OrderinvoicesCustomBatchRequestEntryCreateRefundInvoiceReturnOption $returnOption)
  {
    $this->returnOption = $returnOption;
  }
  
  public function getReturnOption()
  {
    return $this->returnOption;
  }
  
  public function setShipmentInvoices($shipmentInvoices)
  {
    $this->shipmentInvoices = $shipmentInvoices;
  }
  
  public function getShipmentInvoices()
  {
    return $this->shipmentInvoices;
  }
}


class_alias(OrderinvoicesCreateRefundInvoiceRequest::class, 'Google_Service_ShoppingContent_OrderinvoicesCreateRefundInvoiceRequest');
