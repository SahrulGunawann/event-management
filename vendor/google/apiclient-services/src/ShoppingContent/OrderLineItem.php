<?php


namespace Google\Service\ShoppingContent;

class OrderLineItem extends \Google\Collection
{
  protected $collection_key = 'returns';
  protected $adjustmentsType = OrderLineItemAdjustment::class;
  protected $adjustmentsDataType = 'array';
  protected $annotationsType = OrderMerchantProvidedAnnotation::class;
  protected $annotationsDataType = 'array';
  protected $cancellationsType = OrderCancellation::class;
  protected $cancellationsDataType = 'array';
  
  public $id;
  protected $priceType = Price::class;
  protected $priceDataType = '';
  protected $productType = OrderLineItemProduct::class;
  protected $productDataType = '';
  
  public $quantityCanceled;
  
  public $quantityDelivered;
  
  public $quantityOrdered;
  
  public $quantityPending;
  
  public $quantityReadyForPickup;
  
  public $quantityReturned;
  
  public $quantityShipped;
  
  public $quantityUndeliverable;
  protected $returnInfoType = OrderLineItemReturnInfo::class;
  protected $returnInfoDataType = '';
  protected $returnsType = OrderReturn::class;
  protected $returnsDataType = 'array';
  protected $shippingDetailsType = OrderLineItemShippingDetails::class;
  protected $shippingDetailsDataType = '';
  protected $taxType = Price::class;
  protected $taxDataType = '';

  
  public function setAdjustments($adjustments)
  {
    $this->adjustments = $adjustments;
  }
  
  public function getAdjustments()
  {
    return $this->adjustments;
  }
  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setCancellations($cancellations)
  {
    $this->cancellations = $cancellations;
  }
  
  public function getCancellations()
  {
    return $this->cancellations;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setPrice(Price $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
  
  public function setProduct(OrderLineItemProduct $product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
  
  public function setQuantityCanceled($quantityCanceled)
  {
    $this->quantityCanceled = $quantityCanceled;
  }
  
  public function getQuantityCanceled()
  {
    return $this->quantityCanceled;
  }
  
  public function setQuantityDelivered($quantityDelivered)
  {
    $this->quantityDelivered = $quantityDelivered;
  }
  
  public function getQuantityDelivered()
  {
    return $this->quantityDelivered;
  }
  
  public function setQuantityOrdered($quantityOrdered)
  {
    $this->quantityOrdered = $quantityOrdered;
  }
  
  public function getQuantityOrdered()
  {
    return $this->quantityOrdered;
  }
  
  public function setQuantityPending($quantityPending)
  {
    $this->quantityPending = $quantityPending;
  }
  
  public function getQuantityPending()
  {
    return $this->quantityPending;
  }
  
  public function setQuantityReadyForPickup($quantityReadyForPickup)
  {
    $this->quantityReadyForPickup = $quantityReadyForPickup;
  }
  
  public function getQuantityReadyForPickup()
  {
    return $this->quantityReadyForPickup;
  }
  
  public function setQuantityReturned($quantityReturned)
  {
    $this->quantityReturned = $quantityReturned;
  }
  
  public function getQuantityReturned()
  {
    return $this->quantityReturned;
  }
  
  public function setQuantityShipped($quantityShipped)
  {
    $this->quantityShipped = $quantityShipped;
  }
  
  public function getQuantityShipped()
  {
    return $this->quantityShipped;
  }
  
  public function setQuantityUndeliverable($quantityUndeliverable)
  {
    $this->quantityUndeliverable = $quantityUndeliverable;
  }
  
  public function getQuantityUndeliverable()
  {
    return $this->quantityUndeliverable;
  }
  
  public function setReturnInfo(OrderLineItemReturnInfo $returnInfo)
  {
    $this->returnInfo = $returnInfo;
  }
  
  public function getReturnInfo()
  {
    return $this->returnInfo;
  }
  
  public function setReturns($returns)
  {
    $this->returns = $returns;
  }
  
  public function getReturns()
  {
    return $this->returns;
  }
  
  public function setShippingDetails(OrderLineItemShippingDetails $shippingDetails)
  {
    $this->shippingDetails = $shippingDetails;
  }
  
  public function getShippingDetails()
  {
    return $this->shippingDetails;
  }
  
  public function setTax(Price $tax)
  {
    $this->tax = $tax;
  }
  
  public function getTax()
  {
    return $this->tax;
  }
}


class_alias(OrderLineItem::class, 'Google_Service_ShoppingContent_OrderLineItem');
