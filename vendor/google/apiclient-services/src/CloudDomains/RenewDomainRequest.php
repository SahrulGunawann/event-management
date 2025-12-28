<?php


namespace Google\Service\CloudDomains;

class RenewDomainRequest extends \Google\Model
{
  
  public $validateOnly;
  protected $yearlyPriceType = Money::class;
  protected $yearlyPriceDataType = '';

  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
  
  public function setYearlyPrice(Money $yearlyPrice)
  {
    $this->yearlyPrice = $yearlyPrice;
  }
  
  public function getYearlyPrice()
  {
    return $this->yearlyPrice;
  }
}


class_alias(RenewDomainRequest::class, 'Google_Service_CloudDomains_RenewDomainRequest');
