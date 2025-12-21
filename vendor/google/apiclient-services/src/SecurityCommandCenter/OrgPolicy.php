<?php


namespace Google\Service\SecurityCommandCenter;

class OrgPolicy extends \Google\Model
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


class_alias(OrgPolicy::class, 'Google_Service_SecurityCommandCenter_OrgPolicy');
