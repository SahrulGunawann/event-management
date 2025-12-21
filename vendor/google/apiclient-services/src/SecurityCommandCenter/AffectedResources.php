<?php


namespace Google\Service\SecurityCommandCenter;

class AffectedResources extends \Google\Model
{
  
  public $count;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
}


class_alias(AffectedResources::class, 'Google_Service_SecurityCommandCenter_AffectedResources');
