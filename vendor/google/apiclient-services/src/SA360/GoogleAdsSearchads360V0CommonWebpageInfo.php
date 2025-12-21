<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonWebpageInfo extends \Google\Collection
{
  protected $collection_key = 'conditions';
  protected $conditionsType = GoogleAdsSearchads360V0CommonWebpageConditionInfo::class;
  protected $conditionsDataType = 'array';
  
  public $coveragePercentage;
  
  public $criterionName;

  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  public function setCoveragePercentage($coveragePercentage)
  {
    $this->coveragePercentage = $coveragePercentage;
  }
  public function getCoveragePercentage()
  {
    return $this->coveragePercentage;
  }
  
  public function setCriterionName($criterionName)
  {
    $this->criterionName = $criterionName;
  }
  
  public function getCriterionName()
  {
    return $this->criterionName;
  }
}


class_alias(GoogleAdsSearchads360V0CommonWebpageInfo::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonWebpageInfo');
