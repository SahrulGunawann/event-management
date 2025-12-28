<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3BoostSpec extends \Google\Collection
{
  protected $collection_key = 'conditionBoostSpecs';
  protected $conditionBoostSpecsType = GoogleCloudDialogflowCxV3BoostSpecConditionBoostSpec::class;
  protected $conditionBoostSpecsDataType = 'array';

  
  public function setConditionBoostSpecs($conditionBoostSpecs)
  {
    $this->conditionBoostSpecs = $conditionBoostSpecs;
  }
  
  public function getConditionBoostSpecs()
  {
    return $this->conditionBoostSpecs;
  }
}


class_alias(GoogleCloudDialogflowCxV3BoostSpec::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3BoostSpec');
