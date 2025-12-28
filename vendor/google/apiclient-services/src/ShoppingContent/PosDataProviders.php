<?php


namespace Google\Service\ShoppingContent;

class PosDataProviders extends \Google\Collection
{
  protected $collection_key = 'posDataProviders';
  
  public $country;
  protected $posDataProvidersType = PosDataProvidersPosDataProvider::class;
  protected $posDataProvidersDataType = 'array';

  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setPosDataProviders($posDataProviders)
  {
    $this->posDataProviders = $posDataProviders;
  }
  
  public function getPosDataProviders()
  {
    return $this->posDataProviders;
  }
}


class_alias(PosDataProviders::class, 'Google_Service_ShoppingContent_PosDataProviders');
