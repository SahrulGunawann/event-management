<?php


namespace Google\Service\AndroidPublisher;

class PointsDetails extends \Google\Model
{
  protected $pointsCouponValueType = Money::class;
  protected $pointsCouponValueDataType = '';
  
  public $pointsDiscountRateMicros;
  
  public $pointsOfferId;
  
  public $pointsSpent;

  
  public function setPointsCouponValue(Money $pointsCouponValue)
  {
    $this->pointsCouponValue = $pointsCouponValue;
  }
  
  public function getPointsCouponValue()
  {
    return $this->pointsCouponValue;
  }
  
  public function setPointsDiscountRateMicros($pointsDiscountRateMicros)
  {
    $this->pointsDiscountRateMicros = $pointsDiscountRateMicros;
  }
  
  public function getPointsDiscountRateMicros()
  {
    return $this->pointsDiscountRateMicros;
  }
  
  public function setPointsOfferId($pointsOfferId)
  {
    $this->pointsOfferId = $pointsOfferId;
  }
  
  public function getPointsOfferId()
  {
    return $this->pointsOfferId;
  }
  
  public function setPointsSpent($pointsSpent)
  {
    $this->pointsSpent = $pointsSpent;
  }
  
  public function getPointsSpent()
  {
    return $this->pointsSpent;
  }
}


class_alias(PointsDetails::class, 'Google_Service_AndroidPublisher_PointsDetails');
