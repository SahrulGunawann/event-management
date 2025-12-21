<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAccessFilterExpressionList extends \Google\Collection
{
  protected $collection_key = 'expressions';
  protected $expressionsType = GoogleAnalyticsAdminV1alphaAccessFilterExpression::class;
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


class_alias(GoogleAnalyticsAdminV1alphaAccessFilterExpressionList::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAccessFilterExpressionList');
