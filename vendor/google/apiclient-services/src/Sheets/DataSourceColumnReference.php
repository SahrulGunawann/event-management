<?php


namespace Google\Service\Sheets;

class DataSourceColumnReference extends \Google\Model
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


class_alias(DataSourceColumnReference::class, 'Google_Service_Sheets_DataSourceColumnReference');
