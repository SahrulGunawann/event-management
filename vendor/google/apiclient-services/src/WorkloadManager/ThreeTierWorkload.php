<?php


namespace Google\Service\WorkloadManager;

class ThreeTierWorkload extends \Google\Model
{
  protected $apiLayerType = APILayerServer::class;
  protected $apiLayerDataType = '';
  protected $backendType = BackendServer::class;
  protected $backendDataType = '';
  
  public $endpoint;
  protected $frontendType = FrontEndServer::class;
  protected $frontendDataType = '';

  
  public function setApiLayer(APILayerServer $apiLayer)
  {
    $this->apiLayer = $apiLayer;
  }
  
  public function getApiLayer()
  {
    return $this->apiLayer;
  }
  
  public function setBackend(BackendServer $backend)
  {
    $this->backend = $backend;
  }
  
  public function getBackend()
  {
    return $this->backend;
  }
  
  public function setEndpoint($endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setFrontend(FrontEndServer $frontend)
  {
    $this->frontend = $frontend;
  }
  
  public function getFrontend()
  {
    return $this->frontend;
  }
}


class_alias(ThreeTierWorkload::class, 'Google_Service_WorkloadManager_ThreeTierWorkload');
