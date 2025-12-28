<?php


namespace Google\Service\AndroidPublisher;

class Regions extends \Google\Collection
{
  protected $collection_key = 'regionCode';
  
  public $regionCode;

  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
}


class_alias(Regions::class, 'Google_Service_AndroidPublisher_Regions');
