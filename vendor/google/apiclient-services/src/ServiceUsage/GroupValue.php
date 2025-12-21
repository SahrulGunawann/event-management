<?php


namespace Google\Service\ServiceUsage;

class GroupValue extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GroupValue::class, 'Google_Service_ServiceUsage_GroupValue');
