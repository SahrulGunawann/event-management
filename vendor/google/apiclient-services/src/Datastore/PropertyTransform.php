<?php


namespace Google\Service\Datastore;

class PropertyTransform extends \Google\Model
{
  
  public const SET_TO_SERVER_VALUE_SERVER_VALUE_UNSPECIFIED = 'SERVER_VALUE_UNSPECIFIED';
  
  public const SET_TO_SERVER_VALUE_REQUEST_TIME = 'REQUEST_TIME';
  protected $appendMissingElementsType = ArrayValue::class;
  protected $appendMissingElementsDataType = '';
  protected $incrementType = Value::class;
  protected $incrementDataType = '';
  protected $maximumType = Value::class;
  protected $maximumDataType = '';
  protected $minimumType = Value::class;
  protected $minimumDataType = '';
  
  public $property;
  protected $removeAllFromArrayType = ArrayValue::class;
  protected $removeAllFromArrayDataType = '';
  
  public $setToServerValue;

  
  public function setAppendMissingElements(ArrayValue $appendMissingElements)
  {
    $this->appendMissingElements = $appendMissingElements;
  }
  
  public function getAppendMissingElements()
  {
    return $this->appendMissingElements;
  }
  
  public function setIncrement(Value $increment)
  {
    $this->increment = $increment;
  }
  
  public function getIncrement()
  {
    return $this->increment;
  }
  
  public function setMaximum(Value $maximum)
  {
    $this->maximum = $maximum;
  }
  
  public function getMaximum()
  {
    return $this->maximum;
  }
  
  public function setMinimum(Value $minimum)
  {
    $this->minimum = $minimum;
  }
  
  public function getMinimum()
  {
    return $this->minimum;
  }
  
  public function setProperty($property)
  {
    $this->property = $property;
  }
  
  public function getProperty()
  {
    return $this->property;
  }
  
  public function setRemoveAllFromArray(ArrayValue $removeAllFromArray)
  {
    $this->removeAllFromArray = $removeAllFromArray;
  }
  
  public function getRemoveAllFromArray()
  {
    return $this->removeAllFromArray;
  }
  
  public function setSetToServerValue($setToServerValue)
  {
    $this->setToServerValue = $setToServerValue;
  }
  
  public function getSetToServerValue()
  {
    return $this->setToServerValue;
  }
}


class_alias(PropertyTransform::class, 'Google_Service_Datastore_PropertyTransform');
