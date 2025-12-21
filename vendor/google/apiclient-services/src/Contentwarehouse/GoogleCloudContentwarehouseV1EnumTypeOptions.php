<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1EnumTypeOptions extends \Google\Collection
{
  protected $collection_key = 'possibleValues';
  
  public $possibleValues;
  
  public $validationCheckDisabled;

  
  public function setPossibleValues($possibleValues)
  {
    $this->possibleValues = $possibleValues;
  }
  
  public function getPossibleValues()
  {
    return $this->possibleValues;
  }
  
  public function setValidationCheckDisabled($validationCheckDisabled)
  {
    $this->validationCheckDisabled = $validationCheckDisabled;
  }
  
  public function getValidationCheckDisabled()
  {
    return $this->validationCheckDisabled;
  }
}


class_alias(GoogleCloudContentwarehouseV1EnumTypeOptions::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1EnumTypeOptions');
