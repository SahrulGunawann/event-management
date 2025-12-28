<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAudience extends \Google\Collection
{
  protected $collection_key = 'filterClauses';
  
  public $adsPersonalizationEnabled;
  
  public $description;
  
  public $displayName;
  protected $eventTriggerType = GoogleAnalyticsAdminV1alphaAudienceEventTrigger::class;
  protected $eventTriggerDataType = '';
  
  public $exclusionDurationMode;
  protected $filterClausesType = GoogleAnalyticsAdminV1alphaAudienceFilterClause::class;
  protected $filterClausesDataType = 'array';
  
  public $membershipDurationDays;
  
  public $name;

  
  public function setAdsPersonalizationEnabled($adsPersonalizationEnabled)
  {
    $this->adsPersonalizationEnabled = $adsPersonalizationEnabled;
  }
  
  public function getAdsPersonalizationEnabled()
  {
    return $this->adsPersonalizationEnabled;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEventTrigger(GoogleAnalyticsAdminV1alphaAudienceEventTrigger $eventTrigger)
  {
    $this->eventTrigger = $eventTrigger;
  }
  
  public function getEventTrigger()
  {
    return $this->eventTrigger;
  }
  
  public function setExclusionDurationMode($exclusionDurationMode)
  {
    $this->exclusionDurationMode = $exclusionDurationMode;
  }
  
  public function getExclusionDurationMode()
  {
    return $this->exclusionDurationMode;
  }
  
  public function setFilterClauses($filterClauses)
  {
    $this->filterClauses = $filterClauses;
  }
  
  public function getFilterClauses()
  {
    return $this->filterClauses;
  }
  
  public function setMembershipDurationDays($membershipDurationDays)
  {
    $this->membershipDurationDays = $membershipDurationDays;
  }
  
  public function getMembershipDurationDays()
  {
    return $this->membershipDurationDays;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaAudience::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAudience');
