<?php


namespace Google\Service\AndroidPublisher;

class RestrictedPaymentCountries extends \Google\Collection
{
  protected $collection_key = 'regionCodes';
  
  public $regionCodes;

  
  public function setRegionCodes($regionCodes)
  {
    $this->regionCodes = $regionCodes;
  }
  
  public function getRegionCodes()
  {
    return $this->regionCodes;
  }
}


class_alias(RestrictedPaymentCountries::class, 'Google_Service_AndroidPublisher_RestrictedPaymentCountries');
