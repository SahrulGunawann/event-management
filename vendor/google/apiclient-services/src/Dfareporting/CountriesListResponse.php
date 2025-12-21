<?php


namespace Google\Service\Dfareporting;

class CountriesListResponse extends \Google\Collection
{
  protected $collection_key = 'countries';
  protected $countriesType = Country::class;
  protected $countriesDataType = 'array';
  
  public $kind;

  
  public function setCountries($countries)
  {
    $this->countries = $countries;
  }
  
  public function getCountries()
  {
    return $this->countries;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(CountriesListResponse::class, 'Google_Service_Dfareporting_CountriesListResponse');
