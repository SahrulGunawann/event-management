<?php


namespace Google\Service\AndroidPublisher;

class ConvertRegionPricesRequest extends \Google\Model
{
  protected $priceType = Money::class;
  protected $priceDataType = '';

  
  public function setPrice(Money $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
}


class_alias(ConvertRegionPricesRequest::class, 'Google_Service_AndroidPublisher_ConvertRegionPricesRequest');
