<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1alpha1Value extends \Google\Model
{
  
  public $boolValue;
  
  public $doubleValue;
  
  public $int64Value;
  
  public $protoValue;
  
  public $stringValue;

  
  public function setBoolValue($boolValue)
  {
    $this->boolValue = $boolValue;
  }
  
  public function getBoolValue()
  {
    return $this->boolValue;
  }
  public function setDoubleValue($doubleValue)
  {
    $this->doubleValue = $doubleValue;
  }
  public function getDoubleValue()
  {
    return $this->doubleValue;
  }
  
  public function setInt64Value($int64Value)
  {
    $this->int64Value = $int64Value;
  }
  
  public function getInt64Value()
  {
    return $this->int64Value;
  }
  
  public function setProtoValue($protoValue)
  {
    $this->protoValue = $protoValue;
  }
  
  public function getProtoValue()
  {
    return $this->protoValue;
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


class_alias(GoogleCloudChannelV1alpha1Value::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1alpha1Value');
