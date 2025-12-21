<?php


namespace Google\Service\Dfareporting;

class RegionsListResponse extends \Google\Collection
{
  protected $collection_key = 'regions';
  
  public $kind;
  protected $regionsType = Region::class;
  protected $regionsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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


class_alias(RegionsListResponse::class, 'Google_Service_Dfareporting_RegionsListResponse');
