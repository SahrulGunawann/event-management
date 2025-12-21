<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ListControlsResponse extends \Google\Collection
{
  protected $collection_key = 'controls';
  protected $controlsType = GoogleCloudRetailV2Control::class;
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


class_alias(GoogleCloudRetailV2ListControlsResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ListControlsResponse');
