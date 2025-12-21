<?php


namespace Google\Service\CloudAsset;

class Feed extends \Google\Collection
{
  
  public const CONTENT_TYPE_CONTENT_TYPE_UNSPECIFIED = 'CONTENT_TYPE_UNSPECIFIED';
  
  public const CONTENT_TYPE_RESOURCE = 'RESOURCE';
  
  public const CONTENT_TYPE_IAM_POLICY = 'IAM_POLICY';
  
  public const CONTENT_TYPE_ORG_POLICY = 'ORG_POLICY';
  
  public const CONTENT_TYPE_ACCESS_POLICY = 'ACCESS_POLICY';
  
  public const CONTENT_TYPE_OS_INVENTORY = 'OS_INVENTORY';
  
  public const CONTENT_TYPE_RELATIONSHIP = 'RELATIONSHIP';
  protected $collection_key = 'relationshipTypes';
  
  public $assetNames;
  
  public $assetTypes;
  protected $conditionType = Expr::class;
  protected $conditionDataType = '';
  
  public $contentType;
  protected $feedOutputConfigType = FeedOutputConfig::class;
  protected $feedOutputConfigDataType = '';
  
  public $name;
  
  public $relationshipTypes;

  
  public function setAssetNames($assetNames)
  {
    $this->assetNames = $assetNames;
  }
  
  public function getAssetNames()
  {
    return $this->assetNames;
  }
  
  public function setAssetTypes($assetTypes)
  {
    $this->assetTypes = $assetTypes;
  }
  
  public function getAssetTypes()
  {
    return $this->assetTypes;
  }
  
  public function setCondition(Expr $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setContentType($contentType)
  {
    $this->contentType = $contentType;
  }
  
  public function getContentType()
  {
    return $this->contentType;
  }
  
  public function setFeedOutputConfig(FeedOutputConfig $feedOutputConfig)
  {
    $this->feedOutputConfig = $feedOutputConfig;
  }
  
  public function getFeedOutputConfig()
  {
    return $this->feedOutputConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(Feed::class, 'Google_Service_CloudAsset_Feed');
