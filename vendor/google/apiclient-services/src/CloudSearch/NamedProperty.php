<?php


namespace Google\Service\CloudSearch;

class NamedProperty extends \Google\Model
{
  
  public $booleanValue;
  protected $dateValuesType = DateValues::class;
  protected $dateValuesDataType = '';
  protected $doubleValuesType = DoubleValues::class;
  protected $doubleValuesDataType = '';
  protected $enumValuesType = EnumValues::class;
  protected $enumValuesDataType = '';
  protected $htmlValuesType = HtmlValues::class;
  protected $htmlValuesDataType = '';
  protected $integerValuesType = IntegerValues::class;
  protected $integerValuesDataType = '';
  
  public $name;
  protected $objectValuesType = ObjectValues::class;
  protected $objectValuesDataType = '';
  protected $textValuesType = TextValues::class;
  protected $textValuesDataType = '';
  protected $timestampValuesType = TimestampValues::class;
  protected $timestampValuesDataType = '';

  
  public function setBooleanValue($booleanValue)
  {
    $this->booleanValue = $booleanValue;
  }
  
  public function getBooleanValue()
  {
    return $this->booleanValue;
  }
  
  public function setDateValues(DateValues $dateValues)
  {
    $this->dateValues = $dateValues;
  }
  
  public function getDateValues()
  {
    return $this->dateValues;
  }
  
  public function setDoubleValues(DoubleValues $doubleValues)
  {
    $this->doubleValues = $doubleValues;
  }
  
  public function getDoubleValues()
  {
    return $this->doubleValues;
  }
  
  public function setEnumValues(EnumValues $enumValues)
  {
    $this->enumValues = $enumValues;
  }
  
  public function getEnumValues()
  {
    return $this->enumValues;
  }
  
  public function setHtmlValues(HtmlValues $htmlValues)
  {
    $this->htmlValues = $htmlValues;
  }
  
  public function getHtmlValues()
  {
    return $this->htmlValues;
  }
  
  public function setIntegerValues(IntegerValues $integerValues)
  {
    $this->integerValues = $integerValues;
  }
  
  public function getIntegerValues()
  {
    return $this->integerValues;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setObjectValues(ObjectValues $objectValues)
  {
    $this->objectValues = $objectValues;
  }
  
  public function getObjectValues()
  {
    return $this->objectValues;
  }
  
  public function setTextValues(TextValues $textValues)
  {
    $this->textValues = $textValues;
  }
  
  public function getTextValues()
  {
    return $this->textValues;
  }
  
  public function setTimestampValues(TimestampValues $timestampValues)
  {
    $this->timestampValues = $timestampValues;
  }
  
  public function getTimestampValues()
  {
    return $this->timestampValues;
  }
}


class_alias(NamedProperty::class, 'Google_Service_CloudSearch_NamedProperty');
