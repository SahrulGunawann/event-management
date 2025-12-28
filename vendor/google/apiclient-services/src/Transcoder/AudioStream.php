<?php


namespace Google\Service\Transcoder;

class AudioStream extends \Google\Collection
{
  protected $collection_key = 'mapping';
  
  public $bitrateBps;
  
  public $channelCount;
  
  public $channelLayout;
  
  public $codec;
  
  public $displayName;
  
  public $languageCode;
  protected $mappingType = AudioMapping::class;
  protected $mappingDataType = 'array';
  
  public $sampleRateHertz;

  
  public function setBitrateBps($bitrateBps)
  {
    $this->bitrateBps = $bitrateBps;
  }
  
  public function getBitrateBps()
  {
    return $this->bitrateBps;
  }
  
  public function setChannelCount($channelCount)
  {
    $this->channelCount = $channelCount;
  }
  
  public function getChannelCount()
  {
    return $this->channelCount;
  }
  
  public function setChannelLayout($channelLayout)
  {
    $this->channelLayout = $channelLayout;
  }
  
  public function getChannelLayout()
  {
    return $this->channelLayout;
  }
  
  public function setCodec($codec)
  {
    $this->codec = $codec;
  }
  
  public function getCodec()
  {
    return $this->codec;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setMapping($mapping)
  {
    $this->mapping = $mapping;
  }
  
  public function getMapping()
  {
    return $this->mapping;
  }
  
  public function setSampleRateHertz($sampleRateHertz)
  {
    $this->sampleRateHertz = $sampleRateHertz;
  }
  
  public function getSampleRateHertz()
  {
    return $this->sampleRateHertz;
  }
}


class_alias(AudioStream::class, 'Google_Service_Transcoder_AudioStream');
