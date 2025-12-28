<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2SearchRequestBoostSpec extends \Google\Collection
{
  protected $collection_key = 'conditionBoostSpecs';
  protected $conditionBoostSpecsType = GoogleCloudRetailV2SearchRequestBoostSpecConditionBoostSpec::class;
  protected $conditionBoostSpecsDataType = 'array';
  
  public $skipBoostSpecValidation;

  
  public function setConditionBoostSpecs($conditionBoostSpecs)
  {
    $this->conditionBoostSpecs = $conditionBoostSpecs;
  }
  
  public function getConditionBoostSpecs()
  {
    return $this->conditionBoostSpecs;
  }
  
  public function setSkipBoostSpecValidation($skipBoostSpecValidation)
  {
    $this->skipBoostSpecValidation = $skipBoostSpecValidation;
  }
  
  public function getSkipBoostSpecValidation()
  {
    return $this->skipBoostSpecValidation;
  }
}


class_alias(GoogleCloudRetailV2SearchRequestBoostSpec::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2SearchRequestBoostSpec');
