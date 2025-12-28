<?php


namespace Google\Service\AndroidPublisher;

class Order extends \Google\Collection
{
  
  public const SALES_CHANNEL_SALES_CHANNEL_UNSPECIFIED = 'SALES_CHANNEL_UNSPECIFIED';
  
  public const SALES_CHANNEL_IN_APP = 'IN_APP';
  
  public const SALES_CHANNEL_PC_EMULATOR = 'PC_EMULATOR';
  
  public const SALES_CHANNEL_NATIVE_PC = 'NATIVE_PC';
  
  public const SALES_CHANNEL_PLAY_STORE = 'PLAY_STORE';
  
  public const SALES_CHANNEL_OUTSIDE_PLAY_STORE = 'OUTSIDE_PLAY_STORE';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_PROCESSED = 'PROCESSED';
  
  public const STATE_CANCELED = 'CANCELED';
  
  public const STATE_PENDING_REFUND = 'PENDING_REFUND';
  
  public const STATE_PARTIALLY_REFUNDED = 'PARTIALLY_REFUNDED';
  
  public const STATE_REFUNDED = 'REFUNDED';
  protected $collection_key = 'lineItems';
  protected $buyerAddressType = BuyerAddress::class;
  protected $buyerAddressDataType = '';
  
  public $createTime;
  protected $developerRevenueInBuyerCurrencyType = Money::class;
  protected $developerRevenueInBuyerCurrencyDataType = '';
  
  public $lastEventTime;
  protected $lineItemsType = LineItem::class;
  protected $lineItemsDataType = 'array';
  protected $orderDetailsType = OrderDetails::class;
  protected $orderDetailsDataType = '';
  protected $orderHistoryType = OrderHistory::class;
  protected $orderHistoryDataType = '';
  
  public $orderId;
  protected $pointsDetailsType = PointsDetails::class;
  protected $pointsDetailsDataType = '';
  
  public $purchaseToken;
  
  public $salesChannel;
  
  public $state;
  protected $taxType = Money::class;
  protected $taxDataType = '';
  protected $totalType = Money::class;
  protected $totalDataType = '';

  
  public function setBuyerAddress(BuyerAddress $buyerAddress)
  {
    $this->buyerAddress = $buyerAddress;
  }
  
  public function getBuyerAddress()
  {
    return $this->buyerAddress;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeveloperRevenueInBuyerCurrency(Money $developerRevenueInBuyerCurrency)
  {
    $this->developerRevenueInBuyerCurrency = $developerRevenueInBuyerCurrency;
  }
  
  public function getDeveloperRevenueInBuyerCurrency()
  {
    return $this->developerRevenueInBuyerCurrency;
  }
  
  public function setLastEventTime($lastEventTime)
  {
    $this->lastEventTime = $lastEventTime;
  }
  
  public function getLastEventTime()
  {
    return $this->lastEventTime;
  }
  
  public function setLineItems($lineItems)
  {
    $this->lineItems = $lineItems;
  }
  
  public function getLineItems()
  {
    return $this->lineItems;
  }
  
  public function setOrderDetails(OrderDetails $orderDetails)
  {
    $this->orderDetails = $orderDetails;
  }
  
  public function getOrderDetails()
  {
    return $this->orderDetails;
  }
  
  public function setOrderHistory(OrderHistory $orderHistory)
  {
    $this->orderHistory = $orderHistory;
  }
  
  public function getOrderHistory()
  {
    return $this->orderHistory;
  }
  
  public function setOrderId($orderId)
  {
    $this->orderId = $orderId;
  }
  
  public function getOrderId()
  {
    return $this->orderId;
  }
  
  public function setPointsDetails(PointsDetails $pointsDetails)
  {
    $this->pointsDetails = $pointsDetails;
  }
  
  public function getPointsDetails()
  {
    return $this->pointsDetails;
  }
  
  public function setPurchaseToken($purchaseToken)
  {
    $this->purchaseToken = $purchaseToken;
  }
  
  public function getPurchaseToken()
  {
    return $this->purchaseToken;
  }
  
  public function setSalesChannel($salesChannel)
  {
    $this->salesChannel = $salesChannel;
  }
  
  public function getSalesChannel()
  {
    return $this->salesChannel;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTax(Money $tax)
  {
    $this->tax = $tax;
  }
  
  public function getTax()
  {
    return $this->tax;
  }
  
  public function setTotal(Money $total)
  {
    $this->total = $total;
  }
  
  public function getTotal()
  {
    return $this->total;
  }
}


class_alias(Order::class, 'Google_Service_AndroidPublisher_Order');
