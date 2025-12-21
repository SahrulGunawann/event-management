<?php


namespace Google\Service\CloudSearch;

class DatePropertyOptions extends \Google\Model
{
  protected $operatorOptionsType = DateOperatorOptions::class;
  protected $operatorOptionsDataType = '';

  
  public function setOperatorOptions(DateOperatorOptions $operatorOptions)
  {
    $this->operatorOptions = $operatorOptions;
  }
  
  public function getOperatorOptions()
  {
    return $this->operatorOptions;
  }
}


class_alias(DatePropertyOptions::class, 'Google_Service_CloudSearch_DatePropertyOptions');
