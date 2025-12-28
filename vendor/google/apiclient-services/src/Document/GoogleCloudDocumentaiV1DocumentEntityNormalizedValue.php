<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1DocumentEntityNormalizedValue extends \Google\Model
{
  protected $addressValueType = GoogleTypePostalAddress::class;
  protected $addressValueDataType = '';
  
  public $booleanValue;
  protected $dateValueType = GoogleTypeDate::class;
  protected $dateValueDataType = '';
  protected $datetimeValueType = GoogleTypeDateTime::class;
  protected $datetimeValueDataType = '';
  
  public $floatValue;
  
  public $integerValue;
  protected $moneyValueType = GoogleTypeMoney::class;
  protected $moneyValueDataType = '';
  
  public $signatureValue;
  
  public $text;

  
  public function setAddressValue(GoogleTypePostalAddress $addressValue)
  {
    $this->addressValue = $addressValue;
  }
  
  public function getAddressValue()
  {
    return $this->addressValue;
  }
  
  public function setBooleanValue($booleanValue)
  {
    $this->booleanValue = $booleanValue;
  }
  
  public function getBooleanValue()
  {
    return $this->booleanValue;
  }
  
  public function setDateValue(GoogleTypeDate $dateValue)
  {
    $this->dateValue = $dateValue;
  }
  
  public function getDateValue()
  {
    return $this->dateValue;
  }
  
  public function setDatetimeValue(GoogleTypeDateTime $datetimeValue)
  {
    $this->datetimeValue = $datetimeValue;
  }
  
  public function getDatetimeValue()
  {
    return $this->datetimeValue;
  }
  
  public function setFloatValue($floatValue)
  {
    $this->floatValue = $floatValue;
  }
  
  public function getFloatValue()
  {
    return $this->floatValue;
  }
  
  public function setIntegerValue($integerValue)
  {
    $this->integerValue = $integerValue;
  }
  
  public function getIntegerValue()
  {
    return $this->integerValue;
  }
  
  public function setMoneyValue(GoogleTypeMoney $moneyValue)
  {
    $this->moneyValue = $moneyValue;
  }
  
  public function getMoneyValue()
  {
    return $this->moneyValue;
  }
  
  public function setSignatureValue($signatureValue)
  {
    $this->signatureValue = $signatureValue;
  }
  
  public function getSignatureValue()
  {
    return $this->signatureValue;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentEntityNormalizedValue::class, 'Google_Service_Document_GoogleCloudDocumentaiV1DocumentEntityNormalizedValue');
