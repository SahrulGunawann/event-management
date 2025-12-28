<?php


namespace Google\Service\Transcoder;

class Manifest extends \Google\Collection
{
  
  public const TYPE_MANIFEST_TYPE_UNSPECIFIED = 'MANIFEST_TYPE_UNSPECIFIED';
  
  public const TYPE_HLS = 'HLS';
  
  public const TYPE_DASH = 'DASH';
  protected $collection_key = 'muxStreams';
  protected $dashType = DashConfig::class;
  protected $dashDataType = '';
  
  public $fileName;
  
  public $muxStreams;
  
  public $type;

  
  public function setDash(DashConfig $dash)
  {
    $this->dash = $dash;
  }
  
  public function getDash()
  {
    return $this->dash;
  }
  
  public function setFileName($fileName)
  {
    $this->fileName = $fileName;
  }
  
  public function getFileName()
  {
    return $this->fileName;
  }
  
  public function setMuxStreams($muxStreams)
  {
    $this->muxStreams = $muxStreams;
  }
  
  public function getMuxStreams()
  {
    return $this->muxStreams;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Manifest::class, 'Google_Service_Transcoder_Manifest');
