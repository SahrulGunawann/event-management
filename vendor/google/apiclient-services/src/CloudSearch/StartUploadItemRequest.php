<?php


namespace Google\Service\CloudSearch;

class StartUploadItemRequest extends \Google\Model
{
  
  public $connectorName;
  protected $debugOptionsType = DebugOptions::class;
  protected $debugOptionsDataType = '';

  
  public function setConnectorName($connectorName)
  {
    $this->connectorName = $connectorName;
  }
  
  public function getConnectorName()
  {
    return $this->connectorName;
  }
  
  public function setDebugOptions(DebugOptions $debugOptions)
  {
    $this->debugOptions = $debugOptions;
  }
  
  public function getDebugOptions()
  {
    return $this->debugOptions;
  }
}


class_alias(StartUploadItemRequest::class, 'Google_Service_CloudSearch_StartUploadItemRequest');
