<?php


namespace Google\Service\ShoppingContent;

class Order extends \Google\Collection
{
  protected $collection_key = 'shipments';
  
  public $acknowledged;
  protected $annotationsType = OrderOrderAnnotation::class;
  protected $annotationsDataType = 'array';
  protected $billingAddressType = OrderAddress::class;
  protected $billingAddressDataType = '';
  protected $customerType = OrderCustomer::class;
  protected $customerDataType = '';
  protected $deliveryDetailsType = OrderDeliveryDetails::class;
  protected $deliveryDetailsDataType = '';
  
  public $id;
  
  public $kind;
  protected $lineItemsType = OrderLineItem::class;
  protected $lineItemsDataType = 'array';
  
  public $merchantId;
  
  public $merchantOrderId;
  protected $netPriceAmountType = Price::class;
  protected $netPriceAmountDataType = '';
  protected $netTaxAmountType = Price::class;
  protected $netTaxAmountDataType = '';
  
  public $paymentStatus;
  protected $pickupDetailsType = OrderPickupDetails::class;
  protected $pickupDetailsDataType = '';
  
  public $placedDate;
  protected $promotionsType = OrderPromotion::class;
  protected $promotionsDataType = 'array';
  protected $refundsType = OrderRefund::class;
  protected $refundsDataType = 'array';
  protected $shipmentsType = OrderShipment::class;
  protected $shipmentsDataType = 'array';
  protected $shippingCostType = Price::class;
  protected $shippingCostDataType = '';
  protected $shippingCostTaxType = Price::class;
  protected $shippingCostTaxDataType = '';
  
  public $status;
  
  public $taxCollector;

  
  public function setAcknowledged($acknowledged)
  {
    $this->acknowledged = $acknowledged;
  }
  
  public function getAcknowledged()
  {
    return $this->acknowledged;
  }
  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setBillingAddress(OrderAddress $billingAddress)
  {
    $this->billingAddress = $billingAddress;
  }
  
  public function getBillingAddress()
  {
    return $this->billingAddress;
  }
  
  public function setCustomer(OrderCustomer $customer)
  {
    $this->customer = $customer;
  }
  
  public function getCustomer()
  {
    return $this->customer;
  }
  
  public function setDeliveryDetails(OrderDeliveryDetails $deliveryDetails)
  {
    $this->deliveryDetails = $deliveryDetails;
  }
  
  public function getDeliveryDetails()
  {
    return $this->deliveryDetails;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLineItems($lineItems)
  {
    $this->lineItems = $lineItems;
  }
  
  public function getLineItems()
  {
    return $this->lineItems;
  }
  
  public function setMerchantId($merchantId)
  {
    $this->merchantId = $merchantId;
  }
  
  public function getMerchantId()
  {
    return $this->merchantId;
  }
  
  public function setMerchantOrderId($merchantOrderId)
  {
    $this->merchantOrderId = $merchantOrderId;
  }
  
  public function getMerchantOrderId()
  {
    return $this->merchantOrderId;
  }
  
  public function setNetPriceAmount(Price $netPriceAmount)
  {
    $this->netPriceAmount = $netPriceAmount;
  }
  
  public function getNetPriceAmount()
  {
    return $this->netPriceAmount;
  }
  
  public function setNetTaxAmount(Price $netTaxAmount)
  {
    $this->netTaxAmount = $netTaxAmount;
  }
  
  public function getNetTaxAmount()
  {
    return $this->netTaxAmount;
  }
  
  public function setPaymentStatus($paymentStatus)
  {
    $this->paymentStatus = $paymentStatus;
  }
  
  public function getPaymentStatus()
  {
    return $this->paymentStatus;
  }
  
  public function setPickupDetails(OrderPickupDetails $pickupDetails)
  {
    $this->pickupDetails = $pickupDetails;
  }
  
  public function getPickupDetails()
  {
    return $this->pickupDetails;
  }
  
  public function setPlacedDate($placedDate)
  {
    $this->placedDate = $placedDate;
  }
  
  public function getPlacedDate()
  {
    return $this->placedDate;
  }
  
  public function setPromotions($promotions)
  {
    $this->promotions = $promotions;
  }
  
  public function getPromotions()
  {
    return $this->promotions;
  }
  
  public function setRefunds($refunds)
  {
    $this->refunds = $refunds;
  }
  
  public function getRefunds()
  {
    return $this->refunds;
  }
  
  public function setShipments($shipments)
  {
    $this->shipments = $shipments;
  }
  
  public function getShipments()
  {
    return $this->shipments;
  }
  
  public function setShippingCost(Price $shippingCost)
  {
    $this->shippingCost = $shippingCost;
  }
  
  public function getShippingCost()
  {
    return $this->shippingCost;
  }
  
  public function setShippingCostTax(Price $shippingCostTax)
  {
    $this->shippingCostTax = $shippingCostTax;
  }
  
  public function getShippingCostTax()
  {
    return $this->shippingCostTax;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTaxCollector($taxCollector)
  {
    $this->taxCollector = $taxCollector;
  }
  
  public function getTaxCollector()
  {
    return $this->taxCollector;
  }
}


class_alias(Order::class, 'Google_Service_ShoppingContent_Order');
