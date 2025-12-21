<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAudienceSimpleFilter extends \Google\Model
{
  protected $filterExpressionType = GoogleAnalyticsAdminV1alphaAudienceFilterExpression::class;
  protected $filterExpressionDataType = '';
  
  public $scope;

  
  public function setFilterExpression(GoogleAnalyticsAdminV1alphaAudienceFilterExpression $filterExpression)
  {
    $this->filterExpression = $filterExpression;
  }
  
  public function getFilterExpression()
  {
    return $this->filterExpression;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaAudienceSimpleFilter::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAudienceSimpleFilter');
