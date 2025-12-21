<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1alpha1Parameter extends \Google\Model
{
  
  public $editable;
  
  public $name;
  protected $valueType = GoogleCloudChannelV1alpha1Value::class;
  protected $valueDataType = '';

  
  public function setEditable($editable)
  {
    $this->editable = $editable;
  }
  
  public function getEditable()
  {
    return $this->editable;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setValue(GoogleCloudChannelV1alpha1Value $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudChannelV1alpha1Parameter::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1alpha1Parameter');
