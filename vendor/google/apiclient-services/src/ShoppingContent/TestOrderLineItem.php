<?php


namespace Google\Service\ShoppingContent;

class TestOrderLineItem extends \Google\Model
{
  protected $productType = TestOrderLineItemProduct::class;
  protected $productDataType = '';
  
  public $quantityOrdered;
  protected $returnInfoType = OrderLineItemReturnInfo::class;
  protected $returnInfoDataType = '';
  protected $shippingDetailsType = OrderLineItemShippingDetails::class;
  protected $shippingDetailsDataType = '';

  
  public function setProduct(TestOrderLineItemProduct $product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
  
  public function setQuantityOrdered($quantityOrdered)
  {
    $this->quantityOrdered = $quantityOrdered;
  }
  
  public function getQuantityOrdered()
  {
    return $this->quantityOrdered;
  }
  
  public function setReturnInfo(OrderLineItemReturnInfo $returnInfo)
  {
    $this->returnInfo = $returnInfo;
  }
  
  public function getReturnInfo()
  {
    return $this->returnInfo;
  }
  
  public function setShippingDetails(OrderLineItemShippingDetails $shippingDetails)
  {
    $this->shippingDetails = $shippingDetails;
  }
  
  public function getShippingDetails()
  {
    return $this->shippingDetails;
  }
}


class_alias(TestOrderLineItem::class, 'Google_Service_ShoppingContent_TestOrderLineItem');
