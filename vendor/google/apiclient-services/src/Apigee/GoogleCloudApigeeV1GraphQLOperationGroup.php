<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1GraphQLOperationGroup extends \Google\Collection
{
  protected $collection_key = 'operationConfigs';
  
  public $operationConfigType;
  protected $operationConfigsType = GoogleCloudApigeeV1GraphQLOperationConfig::class;
  protected $operationConfigsDataType = 'array';

  
  public function setOperationConfigType($operationConfigType)
  {
    $this->operationConfigType = $operationConfigType;
  }
  
  public function getOperationConfigType()
  {
    return $this->operationConfigType;
  }
  
  public function setOperationConfigs($operationConfigs)
  {
    $this->operationConfigs = $operationConfigs;
  }
  
  public function getOperationConfigs()
  {
    return $this->operationConfigs;
  }
}


class_alias(GoogleCloudApigeeV1GraphQLOperationGroup::class, 'Google_Service_Apigee_GoogleCloudApigeeV1GraphQLOperationGroup');
