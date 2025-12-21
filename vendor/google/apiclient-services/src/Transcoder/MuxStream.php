<?php


namespace Google\Service\Transcoder;

class MuxStream extends \Google\Collection
{
  protected $collection_key = 'elementaryStreams';
  
  public $container;
  
  public $elementaryStreams;
  
  public $encryptionId;
  
  public $fileName;
  protected $fmp4Type = Fmp4Config::class;
  protected $fmp4DataType = '';
  
  public $key;
  protected $segmentSettingsType = SegmentSettings::class;
  protected $segmentSettingsDataType = '';

  
  public function setContainer($container)
  {
    $this->container = $container;
  }
  
  public function getContainer()
  {
    return $this->container;
  }
  
  public function setElementaryStreams($elementaryStreams)
  {
    $this->elementaryStreams = $elementaryStreams;
  }
  
  public function getElementaryStreams()
  {
    return $this->elementaryStreams;
  }
  
  public function setEncryptionId($encryptionId)
  {
    $this->encryptionId = $encryptionId;
  }
  
  public function getEncryptionId()
  {
    return $this->encryptionId;
  }
  
  public function setFileName($fileName)
  {
    $this->fileName = $fileName;
  }
  
  public function getFileName()
  {
    return $this->fileName;
  }
  
  public function setFmp4(Fmp4Config $fmp4)
  {
    $this->fmp4 = $fmp4;
  }
  
  public function getFmp4()
  {
    return $this->fmp4;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setSegmentSettings(SegmentSettings $segmentSettings)
  {
    $this->segmentSettings = $segmentSettings;
  }
  
  public function getSegmentSettings()
  {
    return $this->segmentSettings;
  }
}


class_alias(MuxStream::class, 'Google_Service_Transcoder_MuxStream');
