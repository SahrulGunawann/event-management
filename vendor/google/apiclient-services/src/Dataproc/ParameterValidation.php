<?php


namespace Google\Service\Dataproc;

class ParameterValidation extends \Google\Model
{
  protected $regexType = RegexValidation::class;
  protected $regexDataType = '';
  protected $valuesType = ValueValidation::class;
  protected $valuesDataType = '';

  
  public function setRegex(RegexValidation $regex)
  {
    $this->regex = $regex;
  }
  
  public function getRegex()
  {
    return $this->regex;
  }
  
  public function setValues(ValueValidation $values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(ParameterValidation::class, 'Google_Service_Dataproc_ParameterValidation');
