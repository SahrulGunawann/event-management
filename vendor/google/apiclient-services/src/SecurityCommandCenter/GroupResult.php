<?php


namespace Google\Service\SecurityCommandCenter;

class GroupResult extends \Google\Model
{
  
  public $count;
  
  public $properties;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(GroupResult::class, 'Google_Service_SecurityCommandCenter_GroupResult');
