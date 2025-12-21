<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAudienceEventFilter extends \Google\Model
{
  
  public $eventName;
  protected $eventParameterFilterExpressionType = GoogleAnalyticsAdminV1alphaAudienceFilterExpression::class;
  protected $eventParameterFilterExpressionDataType = '';

  
  public function setEventName($eventName)
  {
    $this->eventName = $eventName;
  }
  
  public function getEventName()
  {
    return $this->eventName;
  }
  
  public function setEventParameterFilterExpression(GoogleAnalyticsAdminV1alphaAudienceFilterExpression $eventParameterFilterExpression)
  {
    $this->eventParameterFilterExpression = $eventParameterFilterExpression;
  }
  
  public function getEventParameterFilterExpression()
  {
    return $this->eventParameterFilterExpression;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaAudienceEventFilter::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAudienceEventFilter');
