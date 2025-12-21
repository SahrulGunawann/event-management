<?php


namespace Google\Service\ShoppingContent;

class ShipmentInvoiceLineItemInvoice extends \Google\Collection
{
  protected $collection_key = 'shipmentUnitIds';
  
  public $lineItemId;
  
  public $productId;
  
  public $shipmentUnitIds;
  protected $unitInvoiceType = UnitInvoice::class;
  protected $unitInvoiceDataType = '';

  
  public function setLineItemId($lineItemId)
  {
    $this->lineItemId = $lineItemId;
  }
  
  public function getLineItemId()
  {
    return $this->lineItemId;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setShipmentUnitIds($shipmentUnitIds)
  {
    $this->shipmentUnitIds = $shipmentUnitIds;
  }
  
  public function getShipmentUnitIds()
  {
    return $this->shipmentUnitIds;
  }
  
  public function setUnitInvoice(UnitInvoice $unitInvoice)
  {
    $this->unitInvoice = $unitInvoice;
  }
  
  public function getUnitInvoice()
  {
    return $this->unitInvoice;
  }
}


class_alias(ShipmentInvoiceLineItemInvoice::class, 'Google_Service_ShoppingContent_ShipmentInvoiceLineItemInvoice');
