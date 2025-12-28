<?php


namespace Google\Service\MigrationCenterAPI;

class PostgreSqlSetting extends \Google\Model
{
  
  public $boolValue;
  
  public $intValue;
  
  public $realValue;
  
  public $setting;
  
  public $source;
  
  public $stringValue;
  
  public $unit;

  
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
  
  public function setRealValue($realValue)
  {
    $this->realValue = $realValue;
  }
  
  public function getRealValue()
  {
    return $this->realValue;
  }
  
  public function setSetting($setting)
  {
    $this->setting = $setting;
  }
  
  public function getSetting()
  {
    return $this->setting;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
  
  public function setUnit($unit)
  {
    $this->unit = $unit;
  }
  
  public function getUnit()
  {
    return $this->unit;
  }
}


class_alias(PostgreSqlSetting::class, 'Google_Service_MigrationCenterAPI_PostgreSqlSetting');
