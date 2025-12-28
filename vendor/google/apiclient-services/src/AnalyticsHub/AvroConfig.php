<?php


namespace Google\Service\AnalyticsHub;

class AvroConfig extends \Google\Model
{
  
  public $useTopicSchema;
  
  public $writeMetadata;

  
  public function setUseTopicSchema($useTopicSchema)
  {
    $this->useTopicSchema = $useTopicSchema;
  }
  
  public function getUseTopicSchema()
  {
    return $this->useTopicSchema;
  }
  
  public function setWriteMetadata($writeMetadata)
  {
    $this->writeMetadata = $writeMetadata;
  }
  
  public function getWriteMetadata()
  {
    return $this->writeMetadata;
  }
}


class_alias(AvroConfig::class, 'Google_Service_AnalyticsHub_AvroConfig');
