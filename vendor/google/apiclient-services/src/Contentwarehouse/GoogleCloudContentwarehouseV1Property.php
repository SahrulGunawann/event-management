<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1Property extends \Google\Model
{
  protected $dateTimeValuesType = GoogleCloudContentwarehouseV1DateTimeArray::class;
  protected $dateTimeValuesDataType = '';
  protected $enumValuesType = GoogleCloudContentwarehouseV1EnumArray::class;
  protected $enumValuesDataType = '';
  protected $floatValuesType = GoogleCloudContentwarehouseV1FloatArray::class;
  protected $floatValuesDataType = '';
  protected $integerValuesType = GoogleCloudContentwarehouseV1IntegerArray::class;
  protected $integerValuesDataType = '';
  protected $mapPropertyType = GoogleCloudContentwarehouseV1MapProperty::class;
  protected $mapPropertyDataType = '';
  
  public $name;
  protected $propertyValuesType = GoogleCloudContentwarehouseV1PropertyArray::class;
  protected $propertyValuesDataType = '';
  protected $textValuesType = GoogleCloudContentwarehouseV1TextArray::class;
  protected $textValuesDataType = '';
  protected $timestampValuesType = GoogleCloudContentwarehouseV1TimestampArray::class;
  protected $timestampValuesDataType = '';

  
  public function setDateTimeValues(GoogleCloudContentwarehouseV1DateTimeArray $dateTimeValues)
  {
    $this->dateTimeValues = $dateTimeValues;
  }
  
  public function getDateTimeValues()
  {
    return $this->dateTimeValues;
  }
  
  public function setEnumValues(GoogleCloudContentwarehouseV1EnumArray $enumValues)
  {
    $this->enumValues = $enumValues;
  }
  
  public function getEnumValues()
  {
    return $this->enumValues;
  }
  
  public function setFloatValues(GoogleCloudContentwarehouseV1FloatArray $floatValues)
  {
    $this->floatValues = $floatValues;
  }
  
  public function getFloatValues()
  {
    return $this->floatValues;
  }
  
  public function setIntegerValues(GoogleCloudContentwarehouseV1IntegerArray $integerValues)
  {
    $this->integerValues = $integerValues;
  }
  
  public function getIntegerValues()
  {
    return $this->integerValues;
  }
  
  public function setMapProperty(GoogleCloudContentwarehouseV1MapProperty $mapProperty)
  {
    $this->mapProperty = $mapProperty;
  }
  
  public function getMapProperty()
  {
    return $this->mapProperty;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPropertyValues(GoogleCloudContentwarehouseV1PropertyArray $propertyValues)
  {
    $this->propertyValues = $propertyValues;
  }
  
  public function getPropertyValues()
  {
    return $this->propertyValues;
  }
  
  public function setTextValues(GoogleCloudContentwarehouseV1TextArray $textValues)
  {
    $this->textValues = $textValues;
  }
  
  public function getTextValues()
  {
    return $this->textValues;
  }
  
  public function setTimestampValues(GoogleCloudContentwarehouseV1TimestampArray $timestampValues)
  {
    $this->timestampValues = $timestampValues;
  }
  
  public function getTimestampValues()
  {
    return $this->timestampValues;
  }
}


class_alias(GoogleCloudContentwarehouseV1Property::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1Property');
