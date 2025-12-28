<?php


namespace Google\Service\Analytics;

class RemarketingAudienceStateBasedAudienceDefinitionExcludeConditions extends \Google\Model
{
  
  public $exclusionDuration;
  
  public $segment;

  
  public function setExclusionDuration($exclusionDuration)
  {
    $this->exclusionDuration = $exclusionDuration;
  }
  
  public function getExclusionDuration()
  {
    return $this->exclusionDuration;
  }
  
  public function setSegment($segment)
  {
    $this->segment = $segment;
  }
  
  public function getSegment()
  {
    return $this->segment;
  }
}


class_alias(RemarketingAudienceStateBasedAudienceDefinitionExcludeConditions::class, 'Google_Service_Analytics_RemarketingAudienceStateBasedAudienceDefinitionExcludeConditions');
