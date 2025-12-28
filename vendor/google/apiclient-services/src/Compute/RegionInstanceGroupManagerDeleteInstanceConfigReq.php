<?php


namespace Google\Service\Compute;

class RegionInstanceGroupManagerDeleteInstanceConfigReq extends \Google\Collection
{
  protected $collection_key = 'names';
  
  public $names;

  
  public function setNames($names)
  {
    $this->names = $names;
  }
  
  public function getNames()
  {
    return $this->names;
  }
}


class_alias(RegionInstanceGroupManagerDeleteInstanceConfigReq::class, 'Google_Service_Compute_RegionInstanceGroupManagerDeleteInstanceConfigReq');
