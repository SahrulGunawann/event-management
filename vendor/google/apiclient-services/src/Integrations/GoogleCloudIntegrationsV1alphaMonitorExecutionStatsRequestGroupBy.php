<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestGroupBy extends \Google\Collection
{
  protected $collection_key = 'fields';
  
  public $fields;
  
  public $reducer;

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setReducer($reducer)
  {
    $this->reducer = $reducer;
  }
  
  public function getReducer()
  {
    return $this->reducer;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestGroupBy::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaMonitorExecutionStatsRequestGroupBy');
