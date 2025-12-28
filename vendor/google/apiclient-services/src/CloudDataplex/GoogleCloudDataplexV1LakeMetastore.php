<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1LakeMetastore extends \Google\Model
{
  
  public $service;

  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(GoogleCloudDataplexV1LakeMetastore::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1LakeMetastore');
