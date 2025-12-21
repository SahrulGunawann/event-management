<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaAccessFilterExpressionList extends \Google\Collection
{
  protected $collection_key = 'expressions';
  protected $expressionsType = GoogleAnalyticsAdminV1betaAccessFilterExpression::class;
  protected $expressionsDataType = 'array';

  
  public function setExpressions($expressions)
  {
    $this->expressions = $expressions;
  }
  
  public function getExpressions()
  {
    return $this->expressions;
  }
}


class_alias(GoogleAnalyticsAdminV1betaAccessFilterExpressionList::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaAccessFilterExpressionList');
