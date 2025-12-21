<?php


namespace Google\Service\AndroidPublisher;

class OneTimeProductRentPurchaseOption extends \Google\Model
{
  
  public $expirationPeriod;
  
  public $rentalPeriod;

  
  public function setExpirationPeriod($expirationPeriod)
  {
    $this->expirationPeriod = $expirationPeriod;
  }
  
  public function getExpirationPeriod()
  {
    return $this->expirationPeriod;
  }
  
  public function setRentalPeriod($rentalPeriod)
  {
    $this->rentalPeriod = $rentalPeriod;
  }
  
  public function getRentalPeriod()
  {
    return $this->rentalPeriod;
  }
}


class_alias(OneTimeProductRentPurchaseOption::class, 'Google_Service_AndroidPublisher_OneTimeProductRentPurchaseOption');
