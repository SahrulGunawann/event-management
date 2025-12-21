<?php


namespace Google\Service\AndroidPublisher;

class OrderDetails extends \Google\Model
{
  
  public $taxInclusive;

  
  public function setTaxInclusive($taxInclusive)
  {
    $this->taxInclusive = $taxInclusive;
  }
  
  public function getTaxInclusive()
  {
    return $this->taxInclusive;
  }
}


class_alias(OrderDetails::class, 'Google_Service_AndroidPublisher_OrderDetails');
