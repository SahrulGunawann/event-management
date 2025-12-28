<?php


namespace Google\Service\AnalyticsData;

class FilterExpression extends \Google\Model
{
  protected $andGroupType = FilterExpressionList::class;
  protected $andGroupDataType = '';
  protected $filterType = Filter::class;
  protected $filterDataType = '';
  protected $notExpressionType = FilterExpression::class;
  protected $notExpressionDataType = '';
  protected $orGroupType = FilterExpressionList::class;
  protected $orGroupDataType = '';

  
  public function setAndGroup(FilterExpressionList $andGroup)
  {
    $this->andGroup = $andGroup;
  }
  
  public function getAndGroup()
  {
    return $this->andGroup;
  }
  
  public function setFilter(Filter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setNotExpression(FilterExpression $notExpression)
  {
    $this->notExpression = $notExpression;
  }
  
  public function getNotExpression()
  {
    return $this->notExpression;
  }
  
  public function setOrGroup(FilterExpressionList $orGroup)
  {
    $this->orGroup = $orGroup;
  }
  
  public function getOrGroup()
  {
    return $this->orGroup;
  }
}


class_alias(FilterExpression::class, 'Google_Service_AnalyticsData_FilterExpression');
