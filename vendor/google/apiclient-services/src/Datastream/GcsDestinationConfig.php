<?php


namespace Google\Service\Datastream;

class GcsDestinationConfig extends \Google\Model
{
  protected $avroFileFormatType = AvroFileFormat::class;
  protected $avroFileFormatDataType = '';
  
  public $fileRotationInterval;
  
  public $fileRotationMb;
  protected $jsonFileFormatType = JsonFileFormat::class;
  protected $jsonFileFormatDataType = '';
  
  public $path;

  
  public function setAvroFileFormat(AvroFileFormat $avroFileFormat)
  {
    $this->avroFileFormat = $avroFileFormat;
  }
  
  public function getAvroFileFormat()
  {
    return $this->avroFileFormat;
  }
  
  public function setFileRotationInterval($fileRotationInterval)
  {
    $this->fileRotationInterval = $fileRotationInterval;
  }
  
  public function getFileRotationInterval()
  {
    return $this->fileRotationInterval;
  }
  
  public function setFileRotationMb($fileRotationMb)
  {
    $this->fileRotationMb = $fileRotationMb;
  }
  
  public function getFileRotationMb()
  {
    return $this->fileRotationMb;
  }
  
  public function setJsonFileFormat(JsonFileFormat $jsonFileFormat)
  {
    $this->jsonFileFormat = $jsonFileFormat;
  }
  
  public function getJsonFileFormat()
  {
    return $this->jsonFileFormat;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(GcsDestinationConfig::class, 'Google_Service_Datastream_GcsDestinationConfig');
