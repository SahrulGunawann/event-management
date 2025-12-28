<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1GrpcOperationGroup extends \Google\Collection
{
  protected $collection_key = 'operationConfigs';
  protected $operationConfigsType = GoogleCloudApigeeV1GrpcOperationConfig::class;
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


class_alias(GoogleCloudApigeeV1GrpcOperationGroup::class, 'Google_Service_Apigee_GoogleCloudApigeeV1GrpcOperationGroup');
