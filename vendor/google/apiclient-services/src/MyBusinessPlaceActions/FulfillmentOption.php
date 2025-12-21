<?php


namespace Google\Service\MyBusinessPlaceActions;

class FulfillmentOption extends \Google\Collection
{
  protected $collection_key = 'availableDay';
  protected $availableDayType = AvailableDay::class;
  protected $availableDayDataType = 'array';
  protected $feeDetailsType = FeeDetails::class;
  protected $feeDetailsDataType = '';
  
  public $fulfillmentType;
  protected $minimumOrderType = Money::class;
  protected $minimumOrderDataType = '';

  
  public function setAvailableDay($availableDay)
  {
    $this->availableDay = $availableDay;
  }
  
  public function getAvailableDay()
  {
    return $this->availableDay;
  }
  
  public function setFeeDetails(FeeDetails $feeDetails)
  {
    $this->feeDetails = $feeDetails;
  }
  
  public function getFeeDetails()
  {
    return $this->feeDetails;
  }
  
  public function setFulfillmentType($fulfillmentType)
  {
    $this->fulfillmentType = $fulfillmentType;
  }
  
  public function getFulfillmentType()
  {
    return $this->fulfillmentType;
  }
  
  public function setMinimumOrder(Money $minimumOrder)
  {
    $this->minimumOrder = $minimumOrder;
  }
  
  public function getMinimumOrder()
  {
    return $this->minimumOrder;
  }
}


class_alias(FulfillmentOption::class, 'Google_Service_MyBusinessPlaceActions_FulfillmentOption');
