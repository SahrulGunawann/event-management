<?php


namespace Google\Service\ShoppingContent;

class TestOrder extends \Google\Collection
{
  protected $collection_key = 'promotions';
  protected $deliveryDetailsType = TestOrderDeliveryDetails::class;
  protected $deliveryDetailsDataType = '';
  
  public $enableOrderinvoices;
  
  public $kind;
  protected $lineItemsType = TestOrderLineItem::class;
  protected $lineItemsDataType = 'array';
  
  public $notificationMode;
  protected $pickupDetailsType = TestOrderPickupDetails::class;
  protected $pickupDetailsDataType = '';
  
  public $predefinedBillingAddress;
  
  public $predefinedDeliveryAddress;
  
  public $predefinedEmail;
  
  public $predefinedPickupDetails;
  protected $promotionsType = OrderPromotion::class;
  protected $promotionsDataType = 'array';
  protected $shippingCostType = Price::class;
  protected $shippingCostDataType = '';
  
  public $shippingOption;

  
  public function setDeliveryDetails(TestOrderDeliveryDetails $deliveryDetails)
  {
    $this->deliveryDetails = $deliveryDetails;
  }
  
  public function getDeliveryDetails()
  {
    return $this->deliveryDetails;
  }
  
  public function setEnableOrderinvoices($enableOrderinvoices)
  {
    $this->enableOrderinvoices = $enableOrderinvoices;
  }
  
  public function getEnableOrderinvoices()
  {
    return $this->enableOrderinvoices;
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
  
  public function setNotificationMode($notificationMode)
  {
    $this->notificationMode = $notificationMode;
  }
  
  public function getNotificationMode()
  {
    return $this->notificationMode;
  }
  
  public function setPickupDetails(TestOrderPickupDetails $pickupDetails)
  {
    $this->pickupDetails = $pickupDetails;
  }
  
  public function getPickupDetails()
  {
    return $this->pickupDetails;
  }
  
  public function setPredefinedBillingAddress($predefinedBillingAddress)
  {
    $this->predefinedBillingAddress = $predefinedBillingAddress;
  }
  
  public function getPredefinedBillingAddress()
  {
    return $this->predefinedBillingAddress;
  }
  
  public function setPredefinedDeliveryAddress($predefinedDeliveryAddress)
  {
    $this->predefinedDeliveryAddress = $predefinedDeliveryAddress;
  }
  
  public function getPredefinedDeliveryAddress()
  {
    return $this->predefinedDeliveryAddress;
  }
  
  public function setPredefinedEmail($predefinedEmail)
  {
    $this->predefinedEmail = $predefinedEmail;
  }
  
  public function getPredefinedEmail()
  {
    return $this->predefinedEmail;
  }
  
  public function setPredefinedPickupDetails($predefinedPickupDetails)
  {
    $this->predefinedPickupDetails = $predefinedPickupDetails;
  }
  
  public function getPredefinedPickupDetails()
  {
    return $this->predefinedPickupDetails;
  }
  
  public function setPromotions($promotions)
  {
    $this->promotions = $promotions;
  }
  
  public function getPromotions()
  {
    return $this->promotions;
  }
  
  public function setShippingCost(Price $shippingCost)
  {
    $this->shippingCost = $shippingCost;
  }
  
  public function getShippingCost()
  {
    return $this->shippingCost;
  }
  
  public function setShippingOption($shippingOption)
  {
    $this->shippingOption = $shippingOption;
  }
  
  public function getShippingOption()
  {
    return $this->shippingOption;
  }
}


class_alias(TestOrder::class, 'Google_Service_ShoppingContent_TestOrder');
