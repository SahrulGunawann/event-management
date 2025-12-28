<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1TestConfig extends \Google\Collection
{
  protected $collection_key = 'trackingParameters';
  
  public $flow;
  
  public $page;
  
  public $trackingParameters;

  
  public function setFlow($flow)
  {
    $this->flow = $flow;
  }
  
  public function getFlow()
  {
    return $this->flow;
  }
  
  public function setPage($page)
  {
    $this->page = $page;
  }
  
  public function getPage()
  {
    return $this->page;
  }
  
  public function setTrackingParameters($trackingParameters)
  {
    $this->trackingParameters = $trackingParameters;
  }
  
  public function getTrackingParameters()
  {
    return $this->trackingParameters;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1TestConfig::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1TestConfig');
