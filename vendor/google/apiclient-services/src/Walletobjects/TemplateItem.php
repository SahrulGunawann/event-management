<?php


namespace Google\Service\Walletobjects;

class TemplateItem extends \Google\Model
{
  public const PREDEFINED_ITEM_PREDEFINED_ITEM_UNSPECIFIED = 'PREDEFINED_ITEM_UNSPECIFIED';
  public const PREDEFINED_ITEM_FREQUENT_FLYER_PROGRAM_NAME_AND_NUMBER = 'FREQUENT_FLYER_PROGRAM_NAME_AND_NUMBER';
  
  public const PREDEFINED_ITEM_frequentFlyerProgramNameAndNumber = 'frequentFlyerProgramNameAndNumber';
  public const PREDEFINED_ITEM_FLIGHT_NUMBER_AND_OPERATING_FLIGHT_NUMBER = 'FLIGHT_NUMBER_AND_OPERATING_FLIGHT_NUMBER';
  
  public const PREDEFINED_ITEM_flightNumberAndOperatingFlightNumber = 'flightNumberAndOperatingFlightNumber';
  protected $firstValueType = FieldSelector::class;
  protected $firstValueDataType = '';
  
  public $predefinedItem;
  protected $secondValueType = FieldSelector::class;
  protected $secondValueDataType = '';

  
  public function setFirstValue(FieldSelector $firstValue)
  {
    $this->firstValue = $firstValue;
  }
  
  public function getFirstValue()
  {
    return $this->firstValue;
  }
  
  public function setPredefinedItem($predefinedItem)
  {
    $this->predefinedItem = $predefinedItem;
  }
  
  public function getPredefinedItem()
  {
    return $this->predefinedItem;
  }
  
  public function setSecondValue(FieldSelector $secondValue)
  {
    $this->secondValue = $secondValue;
  }
  
  public function getSecondValue()
  {
    return $this->secondValue;
  }
}


class_alias(TemplateItem::class, 'Google_Service_Walletobjects_TemplateItem');
