<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaExpandedDataSetFilterExpression extends \Google\Model
{
  protected $andGroupType = GoogleAnalyticsAdminV1alphaExpandedDataSetFilterExpressionList::class;
  protected $andGroupDataType = '';
  protected $filterType = GoogleAnalyticsAdminV1alphaExpandedDataSetFilter::class;
  protected $filterDataType = '';
  protected $notExpressionType = GoogleAnalyticsAdminV1alphaExpandedDataSetFilterExpression::class;
  protected $notExpressionDataType = '';

  
  public function setAndGroup(GoogleAnalyticsAdminV1alphaExpandedDataSetFilterExpressionList $andGroup)
  {
    $this->andGroup = $andGroup;
  }
  
  public function getAndGroup()
  {
    return $this->andGroup;
  }
  
  public function setFilter(GoogleAnalyticsAdminV1alphaExpandedDataSetFilter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setNotExpression(GoogleAnalyticsAdminV1alphaExpandedDataSetFilterExpression $notExpression)
  {
    $this->notExpression = $notExpression;
  }
  
  public function getNotExpression()
  {
    return $this->notExpression;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaExpandedDataSetFilterExpression::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaExpandedDataSetFilterExpression');
