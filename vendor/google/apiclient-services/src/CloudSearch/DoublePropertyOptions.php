<?php


namespace Google\Service\CloudSearch;

class DoublePropertyOptions extends \Google\Model
{
  protected $operatorOptionsType = DoubleOperatorOptions::class;
  protected $operatorOptionsDataType = '';

  
  public function setOperatorOptions(DoubleOperatorOptions $operatorOptions)
  {
    $this->operatorOptions = $operatorOptions;
  }
  
  public function getOperatorOptions()
  {
    return $this->operatorOptions;
  }
}


class_alias(DoublePropertyOptions::class, 'Google_Service_CloudSearch_DoublePropertyOptions');
