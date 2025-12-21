<?php


namespace Google\Service\Analytics;

class RemarketingAudienceStateBasedAudienceDefinition extends \Google\Model
{
  protected $excludeConditionsType = RemarketingAudienceStateBasedAudienceDefinitionExcludeConditions::class;
  protected $excludeConditionsDataType = '';
  protected $includeConditionsType = IncludeConditions::class;
  protected $includeConditionsDataType = '';

  
  public function setExcludeConditions(RemarketingAudienceStateBasedAudienceDefinitionExcludeConditions $excludeConditions)
  {
    $this->excludeConditions = $excludeConditions;
  }
  
  public function getExcludeConditions()
  {
    return $this->excludeConditions;
  }
  
  public function setIncludeConditions(IncludeConditions $includeConditions)
  {
    $this->includeConditions = $includeConditions;
  }
  
  public function getIncludeConditions()
  {
    return $this->includeConditions;
  }
}


class_alias(RemarketingAudienceStateBasedAudienceDefinition::class, 'Google_Service_Analytics_RemarketingAudienceStateBasedAudienceDefinition');
