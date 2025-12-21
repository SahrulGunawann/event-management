<?php


namespace Google\Service\Integrations;

class EnterpriseCrmCardsCellValue extends \Google\Model
{
  
  public $booleanValue;
  public $doubleValue;
  protected $emptyType = GoogleProtobufEmpty::class;
  protected $emptyDataType = '';
  public $empty;
  
  public $longValue;
  
  public $stringValue;

  
  public function setBooleanValue($booleanValue)
  {
    $this->booleanValue = $booleanValue;
  }
  
  public function getBooleanValue()
  {
    return $this->booleanValue;
  }
  public function setDoubleValue($doubleValue)
  {
    $this->doubleValue = $doubleValue;
  }
  public function getDoubleValue()
  {
    return $this->doubleValue;
  }
  
  public function setEmpty(GoogleProtobufEmpty $empty)
  {
    $this->empty = $empty;
  }
  
  public function getEmpty()
  {
    return $this->empty;
  }
  
  public function setLongValue($longValue)
  {
    $this->longValue = $longValue;
  }
  
  public function getLongValue()
  {
    return $this->longValue;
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


class_alias(EnterpriseCrmCardsCellValue::class, 'Google_Service_Integrations_EnterpriseCrmCardsCellValue');
