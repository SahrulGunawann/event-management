<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ListControlsResponse extends \Google\Collection
{
  protected $collection_key = 'controls';
  protected $controlsType = GoogleCloudDiscoveryengineV1Control::class;
  protected $controlsDataType = 'array';
  
  public $nextPageToken;

  
  public function setControls($controls)
  {
    $this->controls = $controls;
  }
  
  public function getControls()
  {
    return $this->controls;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ListControlsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ListControlsResponse');
