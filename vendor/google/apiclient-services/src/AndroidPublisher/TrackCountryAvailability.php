<?php


namespace Google\Service\AndroidPublisher;

class TrackCountryAvailability extends \Google\Collection
{
  protected $collection_key = 'countries';
  protected $countriesType = TrackTargetedCountry::class;
  protected $countriesDataType = 'array';
  
  public $restOfWorld;
  
  public $syncWithProduction;

  
  public function setCountries($countries)
  {
    $this->countries = $countries;
  }
  
  public function getCountries()
  {
    return $this->countries;
  }
  
  public function setRestOfWorld($restOfWorld)
  {
    $this->restOfWorld = $restOfWorld;
  }
  
  public function getRestOfWorld()
  {
    return $this->restOfWorld;
  }
  
  public function setSyncWithProduction($syncWithProduction)
  {
    $this->syncWithProduction = $syncWithProduction;
  }
  
  public function getSyncWithProduction()
  {
    return $this->syncWithProduction;
  }
}


class_alias(TrackCountryAvailability::class, 'Google_Service_AndroidPublisher_TrackCountryAvailability');
