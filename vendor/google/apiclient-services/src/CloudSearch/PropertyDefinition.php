<?php


namespace Google\Service\CloudSearch;

class PropertyDefinition extends \Google\Model
{
  protected $booleanPropertyOptionsType = BooleanPropertyOptions::class;
  protected $booleanPropertyOptionsDataType = '';
  protected $datePropertyOptionsType = DatePropertyOptions::class;
  protected $datePropertyOptionsDataType = '';
  protected $displayOptionsType = PropertyDisplayOptions::class;
  protected $displayOptionsDataType = '';
  protected $doublePropertyOptionsType = DoublePropertyOptions::class;
  protected $doublePropertyOptionsDataType = '';
  protected $enumPropertyOptionsType = EnumPropertyOptions::class;
  protected $enumPropertyOptionsDataType = '';
  protected $htmlPropertyOptionsType = HtmlPropertyOptions::class;
  protected $htmlPropertyOptionsDataType = '';
  protected $integerPropertyOptionsType = IntegerPropertyOptions::class;
  protected $integerPropertyOptionsDataType = '';
  
  public $isFacetable;
  
  public $isRepeatable;
  
  public $isReturnable;
  
  public $isSortable;
  
  public $isSuggestable;
  
  public $isWildcardSearchable;
  
  public $name;
  protected $objectPropertyOptionsType = ObjectPropertyOptions::class;
  protected $objectPropertyOptionsDataType = '';
  protected $textPropertyOptionsType = TextPropertyOptions::class;
  protected $textPropertyOptionsDataType = '';
  protected $timestampPropertyOptionsType = TimestampPropertyOptions::class;
  protected $timestampPropertyOptionsDataType = '';

  
  public function setBooleanPropertyOptions(BooleanPropertyOptions $booleanPropertyOptions)
  {
    $this->booleanPropertyOptions = $booleanPropertyOptions;
  }
  
  public function getBooleanPropertyOptions()
  {
    return $this->booleanPropertyOptions;
  }
  
  public function setDatePropertyOptions(DatePropertyOptions $datePropertyOptions)
  {
    $this->datePropertyOptions = $datePropertyOptions;
  }
  
  public function getDatePropertyOptions()
  {
    return $this->datePropertyOptions;
  }
  
  public function setDisplayOptions(PropertyDisplayOptions $displayOptions)
  {
    $this->displayOptions = $displayOptions;
  }
  
  public function getDisplayOptions()
  {
    return $this->displayOptions;
  }
  
  public function setDoublePropertyOptions(DoublePropertyOptions $doublePropertyOptions)
  {
    $this->doublePropertyOptions = $doublePropertyOptions;
  }
  
  public function getDoublePropertyOptions()
  {
    return $this->doublePropertyOptions;
  }
  
  public function setEnumPropertyOptions(EnumPropertyOptions $enumPropertyOptions)
  {
    $this->enumPropertyOptions = $enumPropertyOptions;
  }
  
  public function getEnumPropertyOptions()
  {
    return $this->enumPropertyOptions;
  }
  
  public function setHtmlPropertyOptions(HtmlPropertyOptions $htmlPropertyOptions)
  {
    $this->htmlPropertyOptions = $htmlPropertyOptions;
  }
  
  public function getHtmlPropertyOptions()
  {
    return $this->htmlPropertyOptions;
  }
  
  public function setIntegerPropertyOptions(IntegerPropertyOptions $integerPropertyOptions)
  {
    $this->integerPropertyOptions = $integerPropertyOptions;
  }
  
  public function getIntegerPropertyOptions()
  {
    return $this->integerPropertyOptions;
  }
  
  public function setIsFacetable($isFacetable)
  {
    $this->isFacetable = $isFacetable;
  }
  
  public function getIsFacetable()
  {
    return $this->isFacetable;
  }
  
  public function setIsRepeatable($isRepeatable)
  {
    $this->isRepeatable = $isRepeatable;
  }
  
  public function getIsRepeatable()
  {
    return $this->isRepeatable;
  }
  
  public function setIsReturnable($isReturnable)
  {
    $this->isReturnable = $isReturnable;
  }
  
  public function getIsReturnable()
  {
    return $this->isReturnable;
  }
  
  public function setIsSortable($isSortable)
  {
    $this->isSortable = $isSortable;
  }
  
  public function getIsSortable()
  {
    return $this->isSortable;
  }
  
  public function setIsSuggestable($isSuggestable)
  {
    $this->isSuggestable = $isSuggestable;
  }
  
  public function getIsSuggestable()
  {
    return $this->isSuggestable;
  }
  
  public function setIsWildcardSearchable($isWildcardSearchable)
  {
    $this->isWildcardSearchable = $isWildcardSearchable;
  }
  
  public function getIsWildcardSearchable()
  {
    return $this->isWildcardSearchable;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setObjectPropertyOptions(ObjectPropertyOptions $objectPropertyOptions)
  {
    $this->objectPropertyOptions = $objectPropertyOptions;
  }
  
  public function getObjectPropertyOptions()
  {
    return $this->objectPropertyOptions;
  }
  
  public function setTextPropertyOptions(TextPropertyOptions $textPropertyOptions)
  {
    $this->textPropertyOptions = $textPropertyOptions;
  }
  
  public function getTextPropertyOptions()
  {
    return $this->textPropertyOptions;
  }
  
  public function setTimestampPropertyOptions(TimestampPropertyOptions $timestampPropertyOptions)
  {
    $this->timestampPropertyOptions = $timestampPropertyOptions;
  }
  
  public function getTimestampPropertyOptions()
  {
    return $this->timestampPropertyOptions;
  }
}


class_alias(PropertyDefinition::class, 'Google_Service_CloudSearch_PropertyDefinition');
