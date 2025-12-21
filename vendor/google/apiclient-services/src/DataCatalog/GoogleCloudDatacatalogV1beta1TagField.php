<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1TagField extends \Google\Model
{
  public $boolValue;
  public $displayName;
  public $doubleValue;
  protected $enumValueType = GoogleCloudDatacatalogV1beta1TagFieldEnumValue::class;
  protected $enumValueDataType = '';
  public $order;
  public $stringValue;
  public $timestampValue;

  public function setBoolValue($boolValue)
  {
    $this->boolValue = $boolValue;
  }
  public function getBoolValue()
  {
    return $this->boolValue;
  }
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  public function getDisplayName()
  {
    return $this->displayName;
  }
  public function setDoubleValue($doubleValue)
  {
    $this->doubleValue = $doubleValue;
  }
  public function getDoubleValue()
  {
    return $this->doubleValue;
  }
  
  public function setEnumValue(GoogleCloudDatacatalogV1beta1TagFieldEnumValue $enumValue)
  {
    $this->enumValue = $enumValue;
  }
  
  public function getEnumValue()
  {
    return $this->enumValue;
  }
  public function setOrder($order)
  {
    $this->order = $order;
  }
  public function getOrder()
  {
    return $this->order;
  }
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  public function getStringValue()
  {
    return $this->stringValue;
  }
  public function setTimestampValue($timestampValue)
  {
    $this->timestampValue = $timestampValue;
  }
  public function getTimestampValue()
  {
    return $this->timestampValue;
  }
}


class_alias(GoogleCloudDatacatalogV1beta1TagField::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1TagField');
