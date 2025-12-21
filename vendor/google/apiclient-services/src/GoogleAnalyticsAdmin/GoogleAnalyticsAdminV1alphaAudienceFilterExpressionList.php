<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAudienceFilterExpressionList extends \Google\Collection
{
  protected $collection_key = 'filterExpressions';
  protected $filterExpressionsType = GoogleAnalyticsAdminV1alphaAudienceFilterExpression::class;
  protected $filterExpressionsDataType = 'array';

  
  public function setFilterExpressions($filterExpressions)
  {
    $this->filterExpressions = $filterExpressions;
  }
  
  public function getFilterExpressions()
  {
    return $this->filterExpressions;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaAudienceFilterExpressionList::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAudienceFilterExpressionList');
