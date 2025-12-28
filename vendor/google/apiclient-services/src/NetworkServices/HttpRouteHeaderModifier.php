<?php


namespace Google\Service\NetworkServices;

class HttpRouteHeaderModifier extends \Google\Collection
{
  protected $collection_key = 'remove';
  
  public $add;
  
  public $remove;
  
  public $set;

  
  public function setAdd($add)
  {
    $this->add = $add;
  }
  
  public function getAdd()
  {
    return $this->add;
  }
  
  public function setRemove($remove)
  {
    $this->remove = $remove;
  }
  
  public function getRemove()
  {
    return $this->remove;
  }
  
  public function setSet($set)
  {
    $this->set = $set;
  }
  
  public function getSet()
  {
    return $this->set;
  }
}


class_alias(HttpRouteHeaderModifier::class, 'Google_Service_NetworkServices_HttpRouteHeaderModifier');
