<?php


namespace Google\Service\Walletobjects;

class LabelValue extends \Google\Model
{
  
  public $label;
  protected $localizedLabelType = LocalizedString::class;
  protected $localizedLabelDataType = '';
  protected $localizedValueType = LocalizedString::class;
  protected $localizedValueDataType = '';
  
  public $value;

  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setLocalizedLabel(LocalizedString $localizedLabel)
  {
    $this->localizedLabel = $localizedLabel;
  }
  
  public function getLocalizedLabel()
  {
    return $this->localizedLabel;
  }
  
  public function setLocalizedValue(LocalizedString $localizedValue)
  {
    $this->localizedValue = $localizedValue;
  }
  
  public function getLocalizedValue()
  {
    return $this->localizedValue;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(LabelValue::class, 'Google_Service_Walletobjects_LabelValue');
