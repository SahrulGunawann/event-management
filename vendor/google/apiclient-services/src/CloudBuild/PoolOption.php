<?php


namespace Google\Service\CloudBuild;

class PoolOption extends \Google\Model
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


class_alias(PoolOption::class, 'Google_Service_CloudBuild_PoolOption');
