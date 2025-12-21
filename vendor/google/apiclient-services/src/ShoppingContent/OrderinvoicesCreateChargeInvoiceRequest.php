<?php


namespace Google\Service\ShoppingContent;

class OrderinvoicesCreateChargeInvoiceRequest extends \Google\Collection
{
  protected $collection_key = 'lineItemInvoices';
  
  public $invoiceId;
  protected $invoiceSummaryType = InvoiceSummary::class;
  protected $invoiceSummaryDataType = '';
  protected $lineItemInvoicesType = ShipmentInvoiceLineItemInvoice::class;
  protected $lineItemInvoicesDataType = 'array';
  
  public $operationId;
  
  public $shipmentGroupId;

  
  public function setInvoiceId($invoiceId)
  {
    $this->invoiceId = $invoiceId;
  }
  
  public function getInvoiceId()
  {
    return $this->invoiceId;
  }
  
  public function setInvoiceSummary(InvoiceSummary $invoiceSummary)
  {
    $this->invoiceSummary = $invoiceSummary;
  }
  
  public function getInvoiceSummary()
  {
    return $this->invoiceSummary;
  }
  
  public function setLineItemInvoices($lineItemInvoices)
  {
    $this->lineItemInvoices = $lineItemInvoices;
  }
  
  public function getLineItemInvoices()
  {
    return $this->lineItemInvoices;
  }
  
  public function setOperationId($operationId)
  {
    $this->operationId = $operationId;
  }
  
  public function getOperationId()
  {
    return $this->operationId;
  }
  
  public function setShipmentGroupId($shipmentGroupId)
  {
    $this->shipmentGroupId = $shipmentGroupId;
  }
  
  public function getShipmentGroupId()
  {
    return $this->shipmentGroupId;
  }
}


class_alias(OrderinvoicesCreateChargeInvoiceRequest::class, 'Google_Service_ShoppingContent_OrderinvoicesCreateChargeInvoiceRequest');
