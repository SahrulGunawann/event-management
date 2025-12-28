<?php


namespace Google\Service\ShoppingContent;

class ShipmentInvoice extends \Google\Collection
{
  protected $collection_key = 'lineItemInvoices';
  protected $invoiceSummaryType = InvoiceSummary::class;
  protected $invoiceSummaryDataType = '';
  protected $lineItemInvoicesType = ShipmentInvoiceLineItemInvoice::class;
  protected $lineItemInvoicesDataType = 'array';
  
  public $shipmentGroupId;

  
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
  
  public function setShipmentGroupId($shipmentGroupId)
  {
    $this->shipmentGroupId = $shipmentGroupId;
  }
  
  public function getShipmentGroupId()
  {
    return $this->shipmentGroupId;
  }
}


class_alias(ShipmentInvoice::class, 'Google_Service_ShoppingContent_ShipmentInvoice');
