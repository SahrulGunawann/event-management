<?php


namespace Google\Service\Bigquery;

class DataPolicyOption extends \Google\Model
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


class_alias(DataPolicyOption::class, 'Google_Service_Bigquery_DataPolicyOption');
