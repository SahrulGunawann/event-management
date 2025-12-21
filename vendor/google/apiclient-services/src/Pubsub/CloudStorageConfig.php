<?php


namespace Google\Service\Pubsub;

class CloudStorageConfig extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_PERMISSION_DENIED = 'PERMISSION_DENIED';
  
  public const STATE_NOT_FOUND = 'NOT_FOUND';
  
  public const STATE_IN_TRANSIT_LOCATION_RESTRICTION = 'IN_TRANSIT_LOCATION_RESTRICTION';
  
  public const STATE_SCHEMA_MISMATCH = 'SCHEMA_MISMATCH';
  protected $avroConfigType = AvroConfig::class;
  protected $avroConfigDataType = '';
  
  public $bucket;
  
  public $filenameDatetimeFormat;
  
  public $filenamePrefix;
  
  public $filenameSuffix;
  
  public $maxBytes;
  
  public $maxDuration;
  
  public $maxMessages;
  
  public $serviceAccountEmail;
  
  public $state;
  protected $textConfigType = TextConfig::class;
  protected $textConfigDataType = '';

  
  public function setAvroConfig(AvroConfig $avroConfig)
  {
    $this->avroConfig = $avroConfig;
  }
  
  public function getAvroConfig()
  {
    return $this->avroConfig;
  }
  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setFilenameDatetimeFormat($filenameDatetimeFormat)
  {
    $this->filenameDatetimeFormat = $filenameDatetimeFormat;
  }
  
  public function getFilenameDatetimeFormat()
  {
    return $this->filenameDatetimeFormat;
  }
  
  public function setFilenamePrefix($filenamePrefix)
  {
    $this->filenamePrefix = $filenamePrefix;
  }
  
  public function getFilenamePrefix()
  {
    return $this->filenamePrefix;
  }
  
  public function setFilenameSuffix($filenameSuffix)
  {
    $this->filenameSuffix = $filenameSuffix;
  }
  
  public function getFilenameSuffix()
  {
    return $this->filenameSuffix;
  }
  
  public function setMaxBytes($maxBytes)
  {
    $this->maxBytes = $maxBytes;
  }
  
  public function getMaxBytes()
  {
    return $this->maxBytes;
  }
  
  public function setMaxDuration($maxDuration)
  {
    $this->maxDuration = $maxDuration;
  }
  
  public function getMaxDuration()
  {
    return $this->maxDuration;
  }
  
  public function setMaxMessages($maxMessages)
  {
    $this->maxMessages = $maxMessages;
  }
  
  public function getMaxMessages()
  {
    return $this->maxMessages;
  }
  
  public function setServiceAccountEmail($serviceAccountEmail)
  {
    $this->serviceAccountEmail = $serviceAccountEmail;
  }
  
  public function getServiceAccountEmail()
  {
    return $this->serviceAccountEmail;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTextConfig(TextConfig $textConfig)
  {
    $this->textConfig = $textConfig;
  }
  
  public function getTextConfig()
  {
    return $this->textConfig;
  }
}


class_alias(CloudStorageConfig::class, 'Google_Service_Pubsub_CloudStorageConfig');
