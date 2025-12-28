<?php


namespace Google\Service\ShoppingContent;

class MerchantOrderReturnItem extends \Google\Collection
{
  protected $collection_key = 'returnShipmentIds';
  protected $customerReturnReasonType = CustomerReturnReason::class;
  protected $customerReturnReasonDataType = '';
  
  public $itemId;
  protected $merchantRejectionReasonType = MerchantRejectionReason::class;
  protected $merchantRejectionReasonDataType = '';
  protected $merchantReturnReasonType = RefundReason::class;
  protected $merchantReturnReasonDataType = '';
  protected $productType = OrderLineItemProduct::class;
  protected $productDataType = '';
  protected $refundableAmountType = MonetaryAmount::class;
  protected $refundableAmountDataType = '';
  
  public $returnItemId;
  
  public $returnShipmentIds;
  
  public $shipmentGroupId;
  
  public $shipmentUnitId;
  
  public $state;

  
  public function setCustomerReturnReason(CustomerReturnReason $customerReturnReason)
  {
    $this->customerReturnReason = $customerReturnReason;
  }
  
  public function getCustomerReturnReason()
  {
    return $this->customerReturnReason;
  }
  
  public function setItemId($itemId)
  {
    $this->itemId = $itemId;
  }
  
  public function getItemId()
  {
    return $this->itemId;
  }
  
  public function setMerchantRejectionReason(MerchantRejectionReason $merchantRejectionReason)
  {
    $this->merchantRejectionReason = $merchantRejectionReason;
  }
  
  public function getMerchantRejectionReason()
  {
    return $this->merchantRejectionReason;
  }
  
  public function setMerchantReturnReason(RefundReason $merchantReturnReason)
  {
    $this->merchantReturnReason = $merchantReturnReason;
  }
  
  public function getMerchantReturnReason()
  {
    return $this->merchantReturnReason;
  }
  
  public function setProduct(OrderLineItemProduct $product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
  
  public function setRefundableAmount(MonetaryAmount $refundableAmount)
  {
    $this->refundableAmount = $refundableAmount;
  }
  
  public function getRefundableAmount()
  {
    return $this->refundableAmount;
  }
  
  public function setReturnItemId($returnItemId)
  {
    $this->returnItemId = $returnItemId;
  }
  
  public function getReturnItemId()
  {
    return $this->returnItemId;
  }
  
  public function setReturnShipmentIds($returnShipmentIds)
  {
    $this->returnShipmentIds = $returnShipmentIds;
  }
  
  public function getReturnShipmentIds()
  {
    return $this->returnShipmentIds;
  }
  
  public function setShipmentGroupId($shipmentGroupId)
  {
    $this->shipmentGroupId = $shipmentGroupId;
  }
  
  public function getShipmentGroupId()
  {
    return $this->shipmentGroupId;
  }
  
  public function setShipmentUnitId($shipmentUnitId)
  {
    $this->shipmentUnitId = $shipmentUnitId;
  }
  
  public function getShipmentUnitId()
  {
    return $this->shipmentUnitId;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(MerchantOrderReturnItem::class, 'Google_Service_ShoppingContent_MerchantOrderReturnItem');
