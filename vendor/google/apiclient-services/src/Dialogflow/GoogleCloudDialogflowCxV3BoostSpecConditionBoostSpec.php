<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3BoostSpecConditionBoostSpec extends \Google\Model
{
  
  public $boost;
  protected $boostControlSpecType = GoogleCloudDialogflowCxV3BoostSpecConditionBoostSpecBoostControlSpec::class;
  protected $boostControlSpecDataType = '';
  
  public $condition;

  
  public function setBoost($boost)
  {
    $this->boost = $boost;
  }
  
  public function getBoost()
  {
    return $this->boost;
  }
  
  public function setBoostControlSpec(GoogleCloudDialogflowCxV3BoostSpecConditionBoostSpecBoostControlSpec $boostControlSpec)
  {
    $this->boostControlSpec = $boostControlSpec;
  }
  
  public function getBoostControlSpec()
  {
    return $this->boostControlSpec;
  }
  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
}


class_alias(GoogleCloudDialogflowCxV3BoostSpecConditionBoostSpec::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3BoostSpecConditionBoostSpec');
