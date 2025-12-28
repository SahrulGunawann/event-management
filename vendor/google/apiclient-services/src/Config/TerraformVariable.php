<?php


namespace Google\Service\Config;

class TerraformVariable extends \Google\Model
{
  
  public $inputValue;

  
  public function setInputValue($inputValue)
  {
    $this->inputValue = $inputValue;
  }
  
  public function getInputValue()
  {
    return $this->inputValue;
  }
}


class_alias(TerraformVariable::class, 'Google_Service_Config_TerraformVariable');
