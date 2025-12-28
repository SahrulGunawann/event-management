<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAudienceFilterExpression extends \Google\Model
{
  protected $andGroupType = GoogleAnalyticsAdminV1alphaAudienceFilterExpressionList::class;
  protected $andGroupDataType = '';
  protected $dimensionOrMetricFilterType = GoogleAnalyticsAdminV1alphaAudienceDimensionOrMetricFilter::class;
  protected $dimensionOrMetricFilterDataType = '';
  protected $eventFilterType = GoogleAnalyticsAdminV1alphaAudienceEventFilter::class;
  protected $eventFilterDataType = '';
  protected $notExpressionType = GoogleAnalyticsAdminV1alphaAudienceFilterExpression::class;
  protected $notExpressionDataType = '';
  protected $orGroupType = GoogleAnalyticsAdminV1alphaAudienceFilterExpressionList::class;
  protected $orGroupDataType = '';

  
  public function setAndGroup(GoogleAnalyticsAdminV1alphaAudienceFilterExpressionList $andGroup)
  {
    $this->andGroup = $andGroup;
  }
  
  public function getAndGroup()
  {
    return $this->andGroup;
  }
  
  public function setDimensionOrMetricFilter(GoogleAnalyticsAdminV1alphaAudienceDimensionOrMetricFilter $dimensionOrMetricFilter)
  {
    $this->dimensionOrMetricFilter = $dimensionOrMetricFilter;
  }
  
  public function getDimensionOrMetricFilter()
  {
    return $this->dimensionOrMetricFilter;
  }
  
  public function setEventFilter(GoogleAnalyticsAdminV1alphaAudienceEventFilter $eventFilter)
  {
    $this->eventFilter = $eventFilter;
  }
  
  public function getEventFilter()
  {
    return $this->eventFilter;
  }
  
  public function setNotExpression(GoogleAnalyticsAdminV1alphaAudienceFilterExpression $notExpression)
  {
    $this->notExpression = $notExpression;
  }
  
  public function getNotExpression()
  {
    return $this->notExpression;
  }
  
  public function setOrGroup(GoogleAnalyticsAdminV1alphaAudienceFilterExpressionList $orGroup)
  {
    $this->orGroup = $orGroup;
  }
  
  public function getOrGroup()
  {
    return $this->orGroup;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaAudienceFilterExpression::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAudienceFilterExpression');
