<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Spec extends \Google\Collection
{
  
  public const PARSING_MODE_PARSING_MODE_UNSPECIFIED = 'PARSING_MODE_UNSPECIFIED';
  
  public const PARSING_MODE_RELAXED = 'RELAXED';
  
  public const PARSING_MODE_STRICT = 'STRICT';
  protected $collection_key = 'sourceMetadata';
  protected $additionalSpecContentsType = GoogleCloudApihubV1AdditionalSpecContent::class;
  protected $additionalSpecContentsDataType = 'array';
  protected $attributesType = GoogleCloudApihubV1AttributeValues::class;
  protected $attributesDataType = 'map';
  protected $contentsType = GoogleCloudApihubV1SpecContents::class;
  protected $contentsDataType = '';
  
  public $createTime;
  protected $detailsType = GoogleCloudApihubV1SpecDetails::class;
  protected $detailsDataType = '';
  
  public $displayName;
  protected $documentationType = GoogleCloudApihubV1Documentation::class;
  protected $documentationDataType = '';
  protected $lintResponseType = GoogleCloudApihubV1LintResponse::class;
  protected $lintResponseDataType = '';
  
  public $name;
  
  public $parsingMode;
  protected $sourceMetadataType = GoogleCloudApihubV1SourceMetadata::class;
  protected $sourceMetadataDataType = 'array';
  
  public $sourceUri;
  protected $specTypeType = GoogleCloudApihubV1AttributeValues::class;
  protected $specTypeDataType = '';
  
  public $updateTime;

  
  public function setAdditionalSpecContents($additionalSpecContents)
  {
    $this->additionalSpecContents = $additionalSpecContents;
  }
  
  public function getAdditionalSpecContents()
  {
    return $this->additionalSpecContents;
  }
  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setContents(GoogleCloudApihubV1SpecContents $contents)
  {
    $this->contents = $contents;
  }
  
  public function getContents()
  {
    return $this->contents;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDetails(GoogleCloudApihubV1SpecDetails $details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDocumentation(GoogleCloudApihubV1Documentation $documentation)
  {
    $this->documentation = $documentation;
  }
  
  public function getDocumentation()
  {
    return $this->documentation;
  }
  
  public function setLintResponse(GoogleCloudApihubV1LintResponse $lintResponse)
  {
    $this->lintResponse = $lintResponse;
  }
  
  public function getLintResponse()
  {
    return $this->lintResponse;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParsingMode($parsingMode)
  {
    $this->parsingMode = $parsingMode;
  }
  
  public function getParsingMode()
  {
    return $this->parsingMode;
  }
  
  public function setSourceMetadata($sourceMetadata)
  {
    $this->sourceMetadata = $sourceMetadata;
  }
  
  public function getSourceMetadata()
  {
    return $this->sourceMetadata;
  }
  
  public function setSourceUri($sourceUri)
  {
    $this->sourceUri = $sourceUri;
  }
  
  public function getSourceUri()
  {
    return $this->sourceUri;
  }
  
  public function setSpecType(GoogleCloudApihubV1AttributeValues $specType)
  {
    $this->specType = $specType;
  }
  
  public function getSpecType()
  {
    return $this->specType;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudApihubV1Spec::class, 'Google_Service_APIhub_GoogleCloudApihubV1Spec');
