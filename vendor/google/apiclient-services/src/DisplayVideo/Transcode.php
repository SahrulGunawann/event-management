<?php


namespace Google\Service\DisplayVideo;

class Transcode extends \Google\Model
{
  
  public $audioBitRateKbps;
  
  public $audioSampleRateHz;
  
  public $bitRateKbps;
  protected $dimensionsType = Dimensions::class;
  protected $dimensionsDataType = '';
  
  public $fileSizeBytes;
  
  public $frameRate;
  
  public $mimeType;
  
  public $name;
  
  public $transcoded;

  
  public function setAudioBitRateKbps($audioBitRateKbps)
  {
    $this->audioBitRateKbps = $audioBitRateKbps;
  }
  
  public function getAudioBitRateKbps()
  {
    return $this->audioBitRateKbps;
  }
  
  public function setAudioSampleRateHz($audioSampleRateHz)
  {
    $this->audioSampleRateHz = $audioSampleRateHz;
  }
  
  public function getAudioSampleRateHz()
  {
    return $this->audioSampleRateHz;
  }
  
  public function setBitRateKbps($bitRateKbps)
  {
    $this->bitRateKbps = $bitRateKbps;
  }
  
  public function getBitRateKbps()
  {
    return $this->bitRateKbps;
  }
  
  public function setDimensions(Dimensions $dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setFileSizeBytes($fileSizeBytes)
  {
    $this->fileSizeBytes = $fileSizeBytes;
  }
  
  public function getFileSizeBytes()
  {
    return $this->fileSizeBytes;
  }
  
  public function setFrameRate($frameRate)
  {
    $this->frameRate = $frameRate;
  }
  
  public function getFrameRate()
  {
    return $this->frameRate;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTranscoded($transcoded)
  {
    $this->transcoded = $transcoded;
  }
  
  public function getTranscoded()
  {
    return $this->transcoded;
  }
}


class_alias(Transcode::class, 'Google_Service_DisplayVideo_Transcode');
