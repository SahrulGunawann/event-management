<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ReportValue extends \Google\Model
{
  protected $dateTimeValueType = GoogleTypeDateTime::class;
  protected $dateTimeValueDataType = '';
  protected $dateValueType = GoogleTypeDate::class;
  protected $dateValueDataType = '';
  protected $decimalValueType = GoogleTypeDecimal::class;
  protected $decimalValueDataType = '';
  
  public $intValue;
  protected $moneyValueType = GoogleTypeMoney::class;
  protected $moneyValueDataType = '';
  
  public $stringValue;

  
  public function setDateTimeValue(GoogleTypeDateTime $dateTimeValue)
  {
    $this->dateTimeValue = $dateTimeValue;
  }
  
  public function getDateTimeValue()
  {
    return $this->dateTimeValue;
  }
  
  public function setDateValue(GoogleTypeDate $dateValue)
  {
    $this->dateValue = $dateValue;
  }
  
  public function getDateValue()
  {
    return $this->dateValue;
  }
  
  public function setDecimalValue(GoogleTypeDecimal $decimalValue)
  {
    $this->decimalValue = $decimalValue;
  }
  
  public function getDecimalValue()
  {
    return $this->decimalValue;
  }
  
  public function setIntValue($intValue)
  {
    $this->intValue = $intValue;
  }
  
  public function getIntValue()
  {
    return $this->intValue;
  }
  
  public function setMoneyValue(GoogleTypeMoney $moneyValue)
  {
    $this->moneyValue = $moneyValue;
  }
  
  public function getMoneyValue()
  {
    return $this->moneyValue;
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


class_alias(GoogleCloudChannelV1ReportValue::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ReportValue');
