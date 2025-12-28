<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1QueryPerformanceOverviewRequest extends \Google\Model
{
  protected $agentPerformanceSourceType = GoogleCloudContactcenterinsightsV1QueryPerformanceOverviewRequestAgentSource::class;
  protected $agentPerformanceSourceDataType = '';
  protected $comparisonQueryIntervalType = GoogleCloudContactcenterinsightsV1QueryInterval::class;
  protected $comparisonQueryIntervalDataType = '';
  
  public $filter;
  protected $queryIntervalType = GoogleCloudContactcenterinsightsV1QueryInterval::class;
  protected $queryIntervalDataType = '';

  
  public function setAgentPerformanceSource(GoogleCloudContactcenterinsightsV1QueryPerformanceOverviewRequestAgentSource $agentPerformanceSource)
  {
    $this->agentPerformanceSource = $agentPerformanceSource;
  }
  
  public function getAgentPerformanceSource()
  {
    return $this->agentPerformanceSource;
  }
  
  public function setComparisonQueryInterval(GoogleCloudContactcenterinsightsV1QueryInterval $comparisonQueryInterval)
  {
    $this->comparisonQueryInterval = $comparisonQueryInterval;
  }
  
  public function getComparisonQueryInterval()
  {
    return $this->comparisonQueryInterval;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setQueryInterval(GoogleCloudContactcenterinsightsV1QueryInterval $queryInterval)
  {
    $this->queryInterval = $queryInterval;
  }
  
  public function getQueryInterval()
  {
    return $this->queryInterval;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1QueryPerformanceOverviewRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1QueryPerformanceOverviewRequest');
