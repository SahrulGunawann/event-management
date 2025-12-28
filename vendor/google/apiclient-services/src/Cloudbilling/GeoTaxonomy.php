<?php


namespace Google\Service\Cloudbilling;

class GeoTaxonomy extends \Google\Collection
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_GLOBAL = 'GLOBAL';
  
  public const TYPE_REGIONAL = 'REGIONAL';
  
  public const TYPE_MULTI_REGIONAL = 'MULTI_REGIONAL';
  protected $collection_key = 'regions';
  
  public $regions;
  
  public $type;

  
  public function setRegions($regions)
  {
    $this->regions = $regions;
  }
  
  public function getRegions()
  {
    return $this->regions;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GeoTaxonomy::class, 'Google_Service_Cloudbilling_GeoTaxonomy');
