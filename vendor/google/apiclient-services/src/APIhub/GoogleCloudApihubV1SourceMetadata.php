<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1SourceMetadata extends \Google\Model
{
  
  public const SOURCE_TYPE_SOURCE_TYPE_UNSPECIFIED = 'SOURCE_TYPE_UNSPECIFIED';
  
  public const SOURCE_TYPE_PLUGIN = 'PLUGIN';
  
  public $originalResourceCreateTime;
  
  public $originalResourceId;
  
  public $originalResourceUpdateTime;
  protected $pluginInstanceActionSourceType = GoogleCloudApihubV1PluginInstanceActionSource::class;
  protected $pluginInstanceActionSourceDataType = '';
  
  public $sourceType;

  
  public function setOriginalResourceCreateTime($originalResourceCreateTime)
  {
    $this->originalResourceCreateTime = $originalResourceCreateTime;
  }
  
  public function getOriginalResourceCreateTime()
  {
    return $this->originalResourceCreateTime;
  }
  
  public function setOriginalResourceId($originalResourceId)
  {
    $this->originalResourceId = $originalResourceId;
  }
  
  public function getOriginalResourceId()
  {
    return $this->originalResourceId;
  }
  
  public function setOriginalResourceUpdateTime($originalResourceUpdateTime)
  {
    $this->originalResourceUpdateTime = $originalResourceUpdateTime;
  }
  
  public function getOriginalResourceUpdateTime()
  {
    return $this->originalResourceUpdateTime;
  }
  
  public function setPluginInstanceActionSource(GoogleCloudApihubV1PluginInstanceActionSource $pluginInstanceActionSource)
  {
    $this->pluginInstanceActionSource = $pluginInstanceActionSource;
  }
  
  public function getPluginInstanceActionSource()
  {
    return $this->pluginInstanceActionSource;
  }
  
  public function setSourceType($sourceType)
  {
    $this->sourceType = $sourceType;
  }
  
  public function getSourceType()
  {
    return $this->sourceType;
  }
}


class_alias(GoogleCloudApihubV1SourceMetadata::class, 'Google_Service_APIhub_GoogleCloudApihubV1SourceMetadata');
