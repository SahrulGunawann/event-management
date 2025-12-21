<?php


namespace Google\Service\SecurityCommandCenter;

class BatchCreateResourceValueConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'resourceValueConfigs';
  protected $resourceValueConfigsType = GoogleCloudSecuritycenterV1ResourceValueConfig::class;
  protected $resourceValueConfigsDataType = 'array';

  
  public function setResourceValueConfigs($resourceValueConfigs)
  {
    $this->resourceValueConfigs = $resourceValueConfigs;
  }
  
  public function getResourceValueConfigs()
  {
    return $this->resourceValueConfigs;
  }
}


class_alias(BatchCreateResourceValueConfigsResponse::class, 'Google_Service_SecurityCommandCenter_BatchCreateResourceValueConfigsResponse');
