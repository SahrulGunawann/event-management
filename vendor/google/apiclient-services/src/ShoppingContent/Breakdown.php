<?php


namespace Google\Service\ShoppingContent;

class Breakdown extends \Google\Collection
{
  protected $collection_key = 'regions';
  
  public $details;
  protected $regionsType = BreakdownRegion::class;
  protected $regionsDataType = 'array';

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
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


class_alias(Breakdown::class, 'Google_Service_ShoppingContent_Breakdown');
