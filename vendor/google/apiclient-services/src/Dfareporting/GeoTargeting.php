<?php


namespace Google\Service\Dfareporting;

class GeoTargeting extends \Google\Collection
{
  protected $collection_key = 'regions';
  protected $citiesType = City::class;
  protected $citiesDataType = 'array';
  protected $countriesType = Country::class;
  protected $countriesDataType = 'array';
  
  public $excludeCountries;
  protected $metrosType = Metro::class;
  protected $metrosDataType = 'array';
  protected $postalCodesType = PostalCode::class;
  protected $postalCodesDataType = 'array';
  protected $regionsType = Region::class;
  protected $regionsDataType = 'array';

  
  public function setCities($cities)
  {
    $this->cities = $cities;
  }
  
  public function getCities()
  {
    return $this->cities;
  }
  
  public function setCountries($countries)
  {
    $this->countries = $countries;
  }
  
  public function getCountries()
  {
    return $this->countries;
  }
  
  public function setExcludeCountries($excludeCountries)
  {
    $this->excludeCountries = $excludeCountries;
  }
  
  public function getExcludeCountries()
  {
    return $this->excludeCountries;
  }
  
  public function setMetros($metros)
  {
    $this->metros = $metros;
  }
  
  public function getMetros()
  {
    return $this->metros;
  }
  
  public function setPostalCodes($postalCodes)
  {
    $this->postalCodes = $postalCodes;
  }
  
  public function getPostalCodes()
  {
    return $this->postalCodes;
  }
  
  public function setRegions($regions)
  {
    $this->regions = $regions;
  }
  
  public function getRegions()
  {
    return $this->regions;
  }
}


class_alias(GeoTargeting::class, 'Google_Service_Dfareporting_GeoTargeting');
