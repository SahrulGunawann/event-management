<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQueryComponent extends \Google\Collection
{
  protected $collection_key = 'fetchFilters';
  
  public $borgTaskMetric;
  
  public $dataFilters;
  
  public $fetchFilters;
  protected $groupByType = GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestGroupBy::class;
  protected $groupByDataType = '';
  public $groupBy;
  
  public $pointOperation;
  
  public $timeDelta;

  
  public function setBorgTaskMetric($borgTaskMetric)
  {
    $this->borgTaskMetric = $borgTaskMetric;
  }
  
  public function getBorgTaskMetric()
  {
    return $this->borgTaskMetric;
  }
  
  public function setDataFilters($dataFilters)
  {
    $this->dataFilters = $dataFilters;
  }
  
  public function getDataFilters()
  {
    return $this->dataFilters;
  }
  
  public function setFetchFilters($fetchFilters)
  {
    $this->fetchFilters = $fetchFilters;
  }
  
  public function getFetchFilters()
  {
    return $this->fetchFilters;
  }
  
  public function setGroupBy(GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestGroupBy $groupBy)
  {
    $this->groupBy = $groupBy;
  }
  
  public function getGroupBy()
  {
    return $this->groupBy;
  }
  
  public function setPointOperation($pointOperation)
  {
    $this->pointOperation = $pointOperation;
  }
  
  public function getPointOperation()
  {
    return $this->pointOperation;
  }
  
  public function setTimeDelta($timeDelta)
  {
    $this->timeDelta = $timeDelta;
  }
  
  public function getTimeDelta()
  {
    return $this->timeDelta;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQueryComponent::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQueryComponent');
