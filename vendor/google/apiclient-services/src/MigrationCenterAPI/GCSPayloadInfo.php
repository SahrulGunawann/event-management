<?php


namespace Google\Service\MigrationCenterAPI;

class GCSPayloadInfo extends \Google\Model
{
  
  public $format;
  
  public $path;

  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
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


class_alias(GCSPayloadInfo::class, 'Google_Service_MigrationCenterAPI_GCSPayloadInfo');
