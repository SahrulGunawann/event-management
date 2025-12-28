<?php


namespace Google\Service\CloudSearch;

class BooleanPropertyOptions extends \Google\Model
{
  protected $operatorOptionsType = BooleanOperatorOptions::class;
  protected $operatorOptionsDataType = '';

  
  public function setOperatorOptions(BooleanOperatorOptions $operatorOptions)
  {
    $this->operatorOptions = $operatorOptions;
  }
  
  public function getOperatorOptions()
  {
    return $this->operatorOptions;
  }
}


class_alias(BooleanPropertyOptions::class, 'Google_Service_CloudSearch_BooleanPropertyOptions');
