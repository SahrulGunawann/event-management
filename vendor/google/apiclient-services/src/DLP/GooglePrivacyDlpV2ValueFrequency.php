<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ValueFrequency extends \Google\Model
{
  
  public $count;
  protected $valueType = GooglePrivacyDlpV2Value::class;
  protected $valueDataType = '';

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setValue(GooglePrivacyDlpV2Value $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GooglePrivacyDlpV2ValueFrequency::class, 'Google_Service_DLP_GooglePrivacyDlpV2ValueFrequency');
