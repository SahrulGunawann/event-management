<?php


namespace Google\Service\MigrationCenterAPI;

class MySqlVariable extends \Google\Model
{
  
  public $category;
  
  public $value;
  
  public $variable;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
  
  public function setVariable($variable)
  {
    $this->variable = $variable;
  }
  
  public function getVariable()
  {
    return $this->variable;
  }
}


class_alias(MySqlVariable::class, 'Google_Service_MigrationCenterAPI_MySqlVariable');
