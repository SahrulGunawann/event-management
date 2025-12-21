<?php


namespace Google\Service\Spanner;

class DatabaseRole extends \Google\Model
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


class_alias(DatabaseRole::class, 'Google_Service_Spanner_DatabaseRole');
