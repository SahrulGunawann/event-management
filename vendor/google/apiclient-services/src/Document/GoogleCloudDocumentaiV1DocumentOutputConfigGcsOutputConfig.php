<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1DocumentOutputConfigGcsOutputConfig extends \Google\Model
{
  
  public $fieldMask;
  
  public $gcsUri;
  protected $shardingConfigType = GoogleCloudDocumentaiV1DocumentOutputConfigGcsOutputConfigShardingConfig::class;
  protected $shardingConfigDataType = '';

  
  public function setFieldMask($fieldMask)
  {
    $this->fieldMask = $fieldMask;
  }
  
  public function getFieldMask()
  {
    return $this->fieldMask;
  }
  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
  }
  
  public function setShardingConfig(GoogleCloudDocumentaiV1DocumentOutputConfigGcsOutputConfigShardingConfig $shardingConfig)
  {
    $this->shardingConfig = $shardingConfig;
  }
  
  public function getShardingConfig()
  {
    return $this->shardingConfig;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentOutputConfigGcsOutputConfig::class, 'Google_Service_Document_GoogleCloudDocumentaiV1DocumentOutputConfigGcsOutputConfig');
