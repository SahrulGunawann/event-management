<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAccessFilterExpression extends \Google\Model
{
  protected $accessFilterType = GoogleAnalyticsAdminV1alphaAccessFilter::class;
  protected $accessFilterDataType = '';
  protected $andGroupType = GoogleAnalyticsAdminV1alphaAccessFilterExpressionList::class;
  protected $andGroupDataType = '';
  protected $notExpressionType = GoogleAnalyticsAdminV1alphaAccessFilterExpression::class;
  protected $notExpressionDataType = '';
  protected $orGroupType = GoogleAnalyticsAdminV1alphaAccessFilterExpressionList::class;
  protected $orGroupDataType = '';

  
  public function setAccessFilter(GoogleAnalyticsAdminV1alphaAccessFilter $accessFilter)
  {
    $this->accessFilter = $accessFilter;
  }
  
  public function getAccessFilter()
  {
    return $this->accessFilter;
  }
  
  public function setAndGroup(GoogleAnalyticsAdminV1alphaAccessFilterExpressionList $andGroup)
  {
    $this->andGroup = $andGroup;
  }
  
  public function getAndGroup()
  {
    return $this->andGroup;
  }
  
  public function setNotExpression(GoogleAnalyticsAdminV1alphaAccessFilterExpression $notExpression)
  {
    $this->notExpression = $notExpression;
  }
  
  public function getNotExpression()
  {
    return $this->notExpression;
  }
  
  public function setOrGroup(GoogleAnalyticsAdminV1alphaAccessFilterExpressionList $orGroup)
  {
    $this->orGroup = $orGroup;
  }
  
  public function getOrGroup()
  {
    return $this->orGroup;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaAccessFilterExpression::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAccessFilterExpression');
