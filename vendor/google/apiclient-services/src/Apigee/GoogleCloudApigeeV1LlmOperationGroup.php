<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1LlmOperationGroup extends \Google\Collection
{
  protected $collection_key = 'operationConfigs';
  protected $operationConfigsType = GoogleCloudApigeeV1LlmOperationConfig::class;
  protected $operationConfigsDataType = 'array';

  
  public function setOperationConfigs($operationConfigs)
  {
    $this->operationConfigs = $operationConfigs;
  }
  
  public function getOperationConfigs()
  {
    return $this->operationConfigs;
  }
}


class_alias(GoogleCloudApigeeV1LlmOperationGroup::class, 'Google_Service_Apigee_GoogleCloudApigeeV1LlmOperationGroup');
