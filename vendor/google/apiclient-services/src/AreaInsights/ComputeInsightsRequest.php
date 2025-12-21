<?php


namespace Google\Service\AreaInsights;

class ComputeInsightsRequest extends \Google\Collection
{
  protected $collection_key = 'insights';
  protected $filterType = Filter::class;
  protected $filterDataType = '';
  
  public $insights;

  
  public function setFilter(Filter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setInsights($insights)
  {
    $this->insights = $insights;
  }
  
  public function getInsights()
  {
    return $this->insights;
  }
}


class_alias(ComputeInsightsRequest::class, 'Google_Service_AreaInsights_ComputeInsightsRequest');
