<?php


namespace Google\Service\Dataflow;

class SendDebugCaptureRequest extends \Google\Model
{
  
  public const DATA_FORMAT_DATA_FORMAT_UNSPECIFIED = 'DATA_FORMAT_UNSPECIFIED';
  
  public const DATA_FORMAT_RAW = 'RAW';
  
  public const DATA_FORMAT_JSON = 'JSON';
  
  public const DATA_FORMAT_ZLIB = 'ZLIB';
  
  public const DATA_FORMAT_BROTLI = 'BROTLI';
  
  public $componentId;
  
  public $data;
  
  public $dataFormat;
  
  public $location;
  
  public $workerId;

  
  public function setComponentId($componentId)
  {
    $this->componentId = $componentId;
  }
  
  public function getComponentId()
  {
    return $this->componentId;
  }
  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setDataFormat($dataFormat)
  {
    $this->dataFormat = $dataFormat;
  }
  
  public function getDataFormat()
  {
    return $this->dataFormat;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setWorkerId($workerId)
  {
    $this->workerId = $workerId;
  }
  
  public function getWorkerId()
  {
    return $this->workerId;
  }
}


class_alias(SendDebugCaptureRequest::class, 'Google_Service_Dataflow_SendDebugCaptureRequest');
