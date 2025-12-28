<?php


namespace Google\Service\Dfareporting;

class CitiesListResponse extends \Google\Collection
{
  protected $collection_key = 'cities';
  protected $citiesType = City::class;
  protected $citiesDataType = 'array';
  
  public $kind;

  
  public function setCities($cities)
  {
    $this->cities = $cities;
  }
  
  public function getCities()
  {
    return $this->cities;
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


class_alias(CitiesListResponse::class, 'Google_Service_Dfareporting_CitiesListResponse');
