<?php


namespace Google\Service\CloudAsset;

class ExportAssetsRequest extends \Google\Collection
{
  
  public const CONTENT_TYPE_CONTENT_TYPE_UNSPECIFIED = 'CONTENT_TYPE_UNSPECIFIED';
  
  public const CONTENT_TYPE_RESOURCE = 'RESOURCE';
  
  public const CONTENT_TYPE_IAM_POLICY = 'IAM_POLICY';
  
  public const CONTENT_TYPE_ORG_POLICY = 'ORG_POLICY';
  
  public const CONTENT_TYPE_ACCESS_POLICY = 'ACCESS_POLICY';
  
  public const CONTENT_TYPE_OS_INVENTORY = 'OS_INVENTORY';
  
  public const CONTENT_TYPE_RELATIONSHIP = 'RELATIONSHIP';
  protected $collection_key = 'relationshipTypes';
  
  public $assetTypes;
  
  public $contentType;
  protected $outputConfigType = OutputConfig::class;
  protected $outputConfigDataType = '';
  
  public $readTime;
  
  public $relationshipTypes;

  
  public function setAssetTypes($assetTypes)
  {
    $this->assetTypes = $assetTypes;
  }
  
  public function getAssetTypes()
  {
    return $this->assetTypes;
  }
  
  public function setContentType($contentType)
  {
    $this->contentType = $contentType;
  }
  
  public function getContentType()
  {
    return $this->contentType;
  }
  
  public function setOutputConfig(OutputConfig $outputConfig)
  {
    $this->outputConfig = $outputConfig;
  }
  
  public function getOutputConfig()
  {
    return $this->outputConfig;
  }
  
  public function setReadTime($readTime)
  {
    $this->readTime = $readTime;
  }
  
  public function getReadTime()
  {
    return $this->readTime;
  }
  
  public function setRelationshipTypes($relationshipTypes)
  {
    $this->relationshipTypes = $relationshipTypes;
  }
  
  public function getRelationshipTypes()
  {
    return $this->relationshipTypes;
  }
}


class_alias(ExportAssetsRequest::class, 'Google_Service_CloudAsset_ExportAssetsRequest');
