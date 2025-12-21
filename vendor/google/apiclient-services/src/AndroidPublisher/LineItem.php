<?php


namespace Google\Service\AndroidPublisher;

class LineItem extends \Google\Model
{
  protected $listingPriceType = Money::class;
  protected $listingPriceDataType = '';
  protected $oneTimePurchaseDetailsType = OneTimePurchaseDetails::class;
  protected $oneTimePurchaseDetailsDataType = '';
  protected $paidAppDetailsType = PaidAppDetails::class;
  protected $paidAppDetailsDataType = '';
  
  public $productId;
  
  public $productTitle;
  protected $subscriptionDetailsType = SubscriptionDetails::class;
  protected $subscriptionDetailsDataType = '';
  protected $taxType = Money::class;
  protected $taxDataType = '';
  protected $totalType = Money::class;
  protected $totalDataType = '';

  
  public function setListingPrice(Money $listingPrice)
  {
    $this->listingPrice = $listingPrice;
  }
  
  public function getListingPrice()
  {
    return $this->listingPrice;
  }
  
  public function setOneTimePurchaseDetails(OneTimePurchaseDetails $oneTimePurchaseDetails)
  {
    $this->oneTimePurchaseDetails = $oneTimePurchaseDetails;
  }
  
  public function getOneTimePurchaseDetails()
  {
    return $this->oneTimePurchaseDetails;
  }
  
  public function setPaidAppDetails(PaidAppDetails $paidAppDetails)
  {
    $this->paidAppDetails = $paidAppDetails;
  }
  
  public function getPaidAppDetails()
  {
    return $this->paidAppDetails;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setProductTitle($productTitle)
  {
    $this->productTitle = $productTitle;
  }
  
  public function getProductTitle()
  {
    return $this->productTitle;
  }
  
  public function setSubscriptionDetails(SubscriptionDetails $subscriptionDetails)
  {
    $this->subscriptionDetails = $subscriptionDetails;
  }
  
  public function getSubscriptionDetails()
  {
    return $this->subscriptionDetails;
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


class_alias(LineItem::class, 'Google_Service_AndroidPublisher_LineItem');
