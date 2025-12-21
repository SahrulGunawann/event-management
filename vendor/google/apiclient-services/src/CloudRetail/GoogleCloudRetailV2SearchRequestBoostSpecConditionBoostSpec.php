<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2SearchRequestBoostSpecConditionBoostSpec extends \Google\Model
{
  
  public $boost;
  
  public $condition;

  
  public function setBoost($boost)
  {
    $this->boost = $boost;
  }
  
  public function getBoost()
  {
    return $this->boost;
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


class_alias(GoogleCloudRetailV2SearchRequestBoostSpecConditionBoostSpec::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2SearchRequestBoostSpecConditionBoostSpec');
