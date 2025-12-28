<?php


namespace Google\Service\Compute;

class BgpRouteAsPath extends \Google\Collection
{
  public const TYPE_AS_PATH_TYPE_SEQUENCE = 'AS_PATH_TYPE_SEQUENCE';
  public const TYPE_AS_PATH_TYPE_SET = 'AS_PATH_TYPE_SET';
  protected $collection_key = 'asns32';
  
  public $asns;
  
  public $asns32;
  
  public $type;

  
  public function setAsns($asns)
  {
    $this->asns = $asns;
  }
  
  public function getAsns()
  {
    return $this->asns;
  }
  
  public function setAsns32($asns32)
  {
    $this->asns32 = $asns32;
  }
  
  public function getAsns32()
  {
    return $this->asns32;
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


class_alias(BgpRouteAsPath::class, 'Google_Service_Compute_BgpRouteAsPath');
