<?php


namespace Google\Service\SaaSServiceManagement;

class Aggregate extends \Google\Model
{
  
  public $count;
  
  public $group;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setGroup($group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
}


class_alias(Aggregate::class, 'Google_Service_SaaSServiceManagement_Aggregate');
