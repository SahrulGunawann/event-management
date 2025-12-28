<?php


namespace Google\Service\Walletobjects;

class FirstRowOption extends \Google\Model
{
  public const TRANSIT_OPTION_TRANSIT_OPTION_UNSPECIFIED = 'TRANSIT_OPTION_UNSPECIFIED';
  public const TRANSIT_OPTION_ORIGIN_AND_DESTINATION_NAMES = 'ORIGIN_AND_DESTINATION_NAMES';
  
  public const TRANSIT_OPTION_originAndDestinationNames = 'originAndDestinationNames';
  public const TRANSIT_OPTION_ORIGIN_AND_DESTINATION_CODES = 'ORIGIN_AND_DESTINATION_CODES';
  
  public const TRANSIT_OPTION_originAndDestinationCodes = 'originAndDestinationCodes';
  public const TRANSIT_OPTION_ORIGIN_NAME = 'ORIGIN_NAME';
  
  public const TRANSIT_OPTION_originName = 'originName';
  protected $fieldOptionType = FieldSelector::class;
  protected $fieldOptionDataType = '';
  
  public $transitOption;

  
  public function setFieldOption(FieldSelector $fieldOption)
  {
    $this->fieldOption = $fieldOption;
  }
  
  public function getFieldOption()
  {
    return $this->fieldOption;
  }
  
  public function setTransitOption($transitOption)
  {
    $this->transitOption = $transitOption;
  }
  
  public function getTransitOption()
  {
    return $this->transitOption;
  }
}


class_alias(FirstRowOption::class, 'Google_Service_Walletobjects_FirstRowOption');
