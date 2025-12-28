<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaAccessFilterExpression extends \Google\Model
{
  protected $accessFilterType = GoogleAnalyticsAdminV1betaAccessFilter::class;
  protected $accessFilterDataType = '';
  protected $andGroupType = GoogleAnalyticsAdminV1betaAccessFilterExpressionList::class;
  protected $andGroupDataType = '';
  protected $notExpressionType = GoogleAnalyticsAdminV1betaAccessFilterExpression::class;
  protected $notExpressionDataType = '';
  protected $orGroupType = GoogleAnalyticsAdminV1betaAccessFilterExpressionList::class;
  protected $orGroupDataType = '';

  
  public function setAccessFilter(GoogleAnalyticsAdminV1betaAccessFilter $accessFilter)
  {
    $this->accessFilter = $accessFilter;
  }
  
  public function getAccessFilter()
  {
    return $this->accessFilter;
  }
  
  public function setAndGroup(GoogleAnalyticsAdminV1betaAccessFilterExpressionList $andGroup)
  {
    $this->andGroup = $andGroup;
  }
  
  public function getAndGroup()
  {
    return $this->andGroup;
  }
  
  public function setNotExpression(GoogleAnalyticsAdminV1betaAccessFilterExpression $notExpression)
  {
    $this->notExpression = $notExpression;
  }
  
  public function getNotExpression()
  {
    return $this->notExpression;
  }
  
  public function setOrGroup(GoogleAnalyticsAdminV1betaAccessFilterExpressionList $orGroup)
  {
    $this->orGroup = $orGroup;
  }
  
  public function getOrGroup()
  {
    return $this->orGroup;
  }
}


class_alias(GoogleAnalyticsAdminV1betaAccessFilterExpression::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaAccessFilterExpression');
