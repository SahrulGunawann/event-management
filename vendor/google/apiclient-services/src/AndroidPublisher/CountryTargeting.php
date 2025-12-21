<?php


namespace Google\Service\AndroidPublisher;

class CountryTargeting extends \Google\Collection
{
  protected $collection_key = 'countries';
  
  public $countries;
  
  public $includeRestOfWorld;

  
  public function setCountries($countries)
  {
    $this->countries = $countries;
  }
  
  public function getCountries()
  {
    return $this->countries;
  }
  
  public function setIncludeRestOfWorld($includeRestOfWorld)
  {
    $this->includeRestOfWorld = $includeRestOfWorld;
  }
  
  public function getIncludeRestOfWorld()
  {
    return $this->includeRestOfWorld;
  }
}


class_alias(CountryTargeting::class, 'Google_Service_AndroidPublisher_CountryTargeting');
