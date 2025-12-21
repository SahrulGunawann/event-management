<?php


namespace Google\Service\Config;

class TerraformOutput extends \Google\Model
{
  
  public $sensitive;
  
  public $value;

  
  public function setSensitive($sensitive)
  {
    $this->sensitive = $sensitive;
  }
  
  public function getSensitive()
  {
    return $this->sensitive;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(TerraformOutput::class, 'Google_Service_Config_TerraformOutput');
