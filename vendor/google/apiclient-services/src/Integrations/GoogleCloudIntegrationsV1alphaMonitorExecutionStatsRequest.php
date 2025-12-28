<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequest extends \Google\Model
{
  
  public $duration;
  
  public $endTime;
  protected $mashQueryType = GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQuery::class;
  protected $mashQueryDataType = '';
  
  public $metricFieldTable;
  
  public $outputPeriod;
  
  public $responseTemplate;

  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setMashQuery(GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestMashQuery $mashQuery)
  {
    $this->mashQuery = $mashQuery;
  }
  
  public function getMashQuery()
  {
    return $this->mashQuery;
  }
  
  public function setMetricFieldTable($metricFieldTable)
  {
    $this->metricFieldTable = $metricFieldTable;
  }
  
  public function getMetricFieldTable()
  {
    return $this->metricFieldTable;
  }
  
  public function setOutputPeriod($outputPeriod)
  {
    $this->outputPeriod = $outputPeriod;
  }
  
  public function getOutputPeriod()
  {
    return $this->outputPeriod;
  }
  
  public function setResponseTemplate($responseTemplate)
  {
    $this->responseTemplate = $responseTemplate;
  }
  
  public function getResponseTemplate()
  {
    return $this->responseTemplate;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequest');
