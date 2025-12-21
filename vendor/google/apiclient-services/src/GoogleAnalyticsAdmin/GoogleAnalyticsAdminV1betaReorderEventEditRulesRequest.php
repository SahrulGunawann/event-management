<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaReorderEventEditRulesRequest extends \Google\Collection
{
  protected $collection_key = 'eventEditRules';
  
  public $eventEditRules;

  
  public function setEventEditRules($eventEditRules)
  {
    $this->eventEditRules = $eventEditRules;
  }
  
  public function getEventEditRules()
  {
    return $this->eventEditRules;
  }
}


class_alias(GoogleAnalyticsAdminV1betaReorderEventEditRulesRequest::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaReorderEventEditRulesRequest');
