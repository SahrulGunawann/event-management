<?php


namespace Google\Service\Sheets;

class ExtendedValue extends \Google\Model
{
  
  public $boolValue;
  protected $errorValueType = ErrorValue::class;
  protected $errorValueDataType = '';
  
  public $formulaValue;
  
  public $numberValue;
  
  public $stringValue;

  
  public function setBoolValue($boolValue)
  {
    $this->boolValue = $boolValue;
  }
  
  public function getBoolValue()
  {
    return $this->boolValue;
  }
  
  public function setErrorValue(ErrorValue $errorValue)
  {
    $this->errorValue = $errorValue;
  }
  
  public function getErrorValue()
  {
    return $this->errorValue;
  }
  
  public function setFormulaValue($formulaValue)
  {
    $this->formulaValue = $formulaValue;
  }
  
  public function getFormulaValue()
  {
    return $this->formulaValue;
  }
  public function setNumberValue($numberValue)
  {
    $this->numberValue = $numberValue;
  }
  public function getNumberValue()
  {
    return $this->numberValue;
  }
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
}


class_alias(ExtendedValue::class, 'Google_Service_Sheets_ExtendedValue');
