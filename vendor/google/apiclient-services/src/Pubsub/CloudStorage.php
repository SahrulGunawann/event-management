<?php


namespace Google\Service\Pubsub;

class CloudStorage extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CLOUD_STORAGE_PERMISSION_DENIED = 'CLOUD_STORAGE_PERMISSION_DENIED';
  
  public const STATE_PUBLISH_PERMISSION_DENIED = 'PUBLISH_PERMISSION_DENIED';
  
  public const STATE_BUCKET_NOT_FOUND = 'BUCKET_NOT_FOUND';
  
  public const STATE_TOO_MANY_OBJECTS = 'TOO_MANY_OBJECTS';
  protected $avroFormatType = AvroFormat::class;
  protected $avroFormatDataType = '';
  
  public $bucket;
  
  public $matchGlob;
  
  public $minimumObjectCreateTime;
  protected $pubsubAvroFormatType = PubSubAvroFormat::class;
  protected $pubsubAvroFormatDataType = '';
  
  public $state;
  protected $textFormatType = TextFormat::class;
  protected $textFormatDataType = '';

  
  public function setAvroFormat(AvroFormat $avroFormat)
  {
    $this->avroFormat = $avroFormat;
  }
  
  public function getAvroFormat()
  {
    return $this->avroFormat;
  }
  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setMatchGlob($matchGlob)
  {
    $this->matchGlob = $matchGlob;
  }
  
  public function getMatchGlob()
  {
    return $this->matchGlob;
  }
  
  public function setMinimumObjectCreateTime($minimumObjectCreateTime)
  {
    $this->minimumObjectCreateTime = $minimumObjectCreateTime;
  }
  
  public function getMinimumObjectCreateTime()
  {
    return $this->minimumObjectCreateTime;
  }
  
  public function setPubsubAvroFormat(PubSubAvroFormat $pubsubAvroFormat)
  {
    $this->pubsubAvroFormat = $pubsubAvroFormat;
  }
  
  public function getPubsubAvroFormat()
  {
    return $this->pubsubAvroFormat;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTextFormat(TextFormat $textFormat)
  {
    $this->textFormat = $textFormat;
  }
  
  public function getTextFormat()
  {
    return $this->textFormat;
  }
}


class_alias(CloudStorage::class, 'Google_Service_Pubsub_CloudStorage');
