<?php


namespace Google\Service\Testing;

class Service extends \Google\Collection
{
  protected $collection_key = 'intentFilter';
  protected $intentFilterType = IntentFilter::class;
  protected $intentFilterDataType = 'array';
  
  public $name;

  
  public function setIntentFilter($intentFilter)
  {
    $this->intentFilter = $intentFilter;
  }
  
  public function getIntentFilter()
  {
    return $this->intentFilter;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Service::class, 'Google_Service_Testing_Service');
