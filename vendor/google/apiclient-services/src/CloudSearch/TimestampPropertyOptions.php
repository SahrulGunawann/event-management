<?php


namespace Google\Service\CloudSearch;

class TimestampPropertyOptions extends \Google\Model
{
  protected $operatorOptionsType = TimestampOperatorOptions::class;
  protected $operatorOptionsDataType = '';

  
  public function setOperatorOptions(TimestampOperatorOptions $operatorOptions)
  {
    $this->operatorOptions = $operatorOptions;
  }
  
  public function getOperatorOptions()
  {
    return $this->operatorOptions;
  }
}


class_alias(TimestampPropertyOptions::class, 'Google_Service_CloudSearch_TimestampPropertyOptions');
