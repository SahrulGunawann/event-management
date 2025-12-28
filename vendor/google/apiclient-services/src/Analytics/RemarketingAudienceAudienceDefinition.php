<?php


namespace Google\Service\Analytics;

class RemarketingAudienceAudienceDefinition extends \Google\Model
{
  protected $includeConditionsType = IncludeConditions::class;
  protected $includeConditionsDataType = '';

  
  public function setIncludeConditions(IncludeConditions $includeConditions)
  {
    $this->includeConditions = $includeConditions;
  }
  
  public function getIncludeConditions()
  {
    return $this->includeConditions;
  }
}


class_alias(RemarketingAudienceAudienceDefinition::class, 'Google_Service_Analytics_RemarketingAudienceAudienceDefinition');
