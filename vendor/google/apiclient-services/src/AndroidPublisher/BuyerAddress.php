<?php


namespace Google\Service\AndroidPublisher;

class BuyerAddress extends \Google\Model
{
  
  public $buyerCountry;
  
  public $buyerPostcode;
  
  public $buyerState;

  
  public function setBuyerCountry($buyerCountry)
  {
    $this->buyerCountry = $buyerCountry;
  }
  
  public function getBuyerCountry()
  {
    return $this->buyerCountry;
  }
  
  public function setBuyerPostcode($buyerPostcode)
  {
    $this->buyerPostcode = $buyerPostcode;
  }
  
  public function getBuyerPostcode()
  {
    return $this->buyerPostcode;
  }
  
  public function setBuyerState($buyerState)
  {
    $this->buyerState = $buyerState;
  }
  
  public function getBuyerState()
  {
    return $this->buyerState;
  }
}


class_alias(BuyerAddress::class, 'Google_Service_AndroidPublisher_BuyerAddress');
