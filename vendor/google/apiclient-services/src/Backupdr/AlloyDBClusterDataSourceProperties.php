<?php


namespace Google\Service\Backupdr;

class AlloyDBClusterDataSourceProperties extends \Google\Model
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


class_alias(AlloyDBClusterDataSourceProperties::class, 'Google_Service_Backupdr_AlloyDBClusterDataSourceProperties');
