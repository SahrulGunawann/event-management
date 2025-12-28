<?php


namespace Google\Service\ShoppingContent;

class OrderreturnsProcessRequest extends \Google\Collection
{
  protected $collection_key = 'returnItems';
  
  public $fullChargeReturnShippingCost;
  
  public $operationId;
  protected $refundShippingFeeType = OrderreturnsRefundOperation::class;
  protected $refundShippingFeeDataType = '';
  protected $returnItemsType = OrderreturnsReturnItem::class;
  protected $returnItemsDataType = 'array';

  
  public function setFullChargeReturnShippingCost($fullChargeReturnShippingCost)
  {
    $this->fullChargeReturnShippingCost = $fullChargeReturnShippingCost;
  }
  
  public function getFullChargeReturnShippingCost()
  {
    return $this->fullChargeReturnShippingCost;
  }
  
  public function setOperationId($operationId)
  {
    $this->operationId = $operationId;
  }
  
  public function getOperationId()
  {
    return $this->operationId;
  }
  
  public function setRefundShippingFee(OrderreturnsRefundOperation $refundShippingFee)
  {
    $this->refundShippingFee = $refundShippingFee;
  }
  
  public function getRefundShippingFee()
  {
    return $this->refundShippingFee;
  }
  
  public function setReturnItems($returnItems)
  {
    $this->returnItems = $returnItems;
  }
  
  public function getReturnItems()
  {
    return $this->returnItems;
  }
}


class_alias(OrderreturnsProcessRequest::class, 'Google_Service_ShoppingContent_OrderreturnsProcessRequest');
