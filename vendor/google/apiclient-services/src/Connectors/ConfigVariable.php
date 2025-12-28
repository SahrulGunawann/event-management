<?php


namespace Google\Service\Connectors;

class ConfigVariable extends \Google\Model
{
  
  public $boolValue;
  
  public $intValue;
  
  public $key;
  protected $secretValueType = Secret::class;
  protected $secretValueDataType = '';
  
  public $stringValue;

  
  public function setBoolValue($boolValue)
  {
    $this->boolValue = $boolValue;
  }
  
  public function getBoolValue()
  {
    return $this->boolValue;
  }
  
  public function setIntValue($intValue)
  {
    $this->intValue = $intValue;
  }
  
  public function getIntValue()
  {
    return $this->intValue;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setSecretValue(Secret $secretValue)
  {
    $this->secretValue = $secretValue;
  }
  
  public function getSecretValue()
  {
    return $this->secretValue;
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


class_alias(ConfigVariable::class, 'Google_Service_Connectors_ConfigVariable');
