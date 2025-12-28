<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAudienceSequenceFilterAudienceSequenceStep extends \Google\Model
{
  
  public $constraintDuration;
  protected $filterExpressionType = GoogleAnalyticsAdminV1alphaAudienceFilterExpression::class;
  protected $filterExpressionDataType = '';
  
  public $immediatelyFollows;
  
  public $scope;

  
  public function setConstraintDuration($constraintDuration)
  {
    $this->constraintDuration = $constraintDuration;
  }
  
  public function getConstraintDuration()
  {
    return $this->constraintDuration;
  }
  
  public function setFilterExpression(GoogleAnalyticsAdminV1alphaAudienceFilterExpression $filterExpression)
  {
    $this->filterExpression = $filterExpression;
  }
  
  public function getFilterExpression()
  {
    return $this->filterExpression;
  }
  
  public function setImmediatelyFollows($immediatelyFollows)
  {
    $this->immediatelyFollows = $immediatelyFollows;
  }
  
  public function getImmediatelyFollows()
  {
    return $this->immediatelyFollows;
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


class_alias(GoogleAnalyticsAdminV1alphaAudienceSequenceFilterAudienceSequenceStep::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAudienceSequenceFilterAudienceSequenceStep');
