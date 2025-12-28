<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaListTaskEntitiesResponse extends \Google\Collection
{
  protected $collection_key = 'taskEntities';
  protected $taskEntitiesType = EnterpriseCrmFrontendsEventbusProtoTaskEntity::class;
  protected $taskEntitiesDataType = 'array';
  public $taskEntities;

  
  public function setTaskEntities($taskEntities)
  {
    $this->taskEntities = $taskEntities;
  }
  
  public function getTaskEntities()
  {
    return $this->taskEntities;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaListTaskEntitiesResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaListTaskEntitiesResponse');
