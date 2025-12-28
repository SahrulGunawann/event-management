<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaExpandedDataSetFilterExpressionList extends \Google\Collection
{
  protected $collection_key = 'filterExpressions';
  protected $filterExpressionsType = GoogleAnalyticsAdminV1alphaExpandedDataSetFilterExpression::class;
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


class_alias(GoogleAnalyticsAdminV1alphaExpandedDataSetFilterExpressionList::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaExpandedDataSetFilterExpressionList');
