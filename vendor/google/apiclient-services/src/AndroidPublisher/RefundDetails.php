<?php


namespace Google\Service\AndroidPublisher;

class RefundDetails extends \Google\Model
{
  protected $taxType = Money::class;
  protected $taxDataType = '';
  protected $totalType = Money::class;
  protected $totalDataType = '';

  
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


class_alias(RefundDetails::class, 'Google_Service_AndroidPublisher_RefundDetails');
