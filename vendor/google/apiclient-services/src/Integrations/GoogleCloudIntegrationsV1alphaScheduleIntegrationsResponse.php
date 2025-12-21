<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaScheduleIntegrationsResponse extends \Google\Collection
{
  protected $collection_key = 'executionInfoIds';
  
  public $executionInfoIds;

  
  public function setExecutionInfoIds($executionInfoIds)
  {
    $this->executionInfoIds = $executionInfoIds;
  }
  
  public function getExecutionInfoIds()
  {
    return $this->executionInfoIds;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaScheduleIntegrationsResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaScheduleIntegrationsResponse');
