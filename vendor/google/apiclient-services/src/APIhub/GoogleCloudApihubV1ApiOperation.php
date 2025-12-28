<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ApiOperation extends \Google\Collection
{
  protected $collection_key = 'sourceMetadata';
  protected $attributesType = GoogleCloudApihubV1AttributeValues::class;
  protected $attributesDataType = 'map';
  
  public $createTime;
  protected $detailsType = GoogleCloudApihubV1OperationDetails::class;
  protected $detailsDataType = '';
  
  public $name;
  protected $sourceMetadataType = GoogleCloudApihubV1SourceMetadata::class;
  protected $sourceMetadataDataType = 'array';
  
  public $spec;
  
  public $updateTime;

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDetails(GoogleCloudApihubV1OperationDetails $details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSourceMetadata($sourceMetadata)
  {
    $this->sourceMetadata = $sourceMetadata;
  }
  
  public function getSourceMetadata()
  {
    return $this->sourceMetadata;
  }
  
  public function setSpec($spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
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


class_alias(GoogleCloudApihubV1ApiOperation::class, 'Google_Service_APIhub_GoogleCloudApihubV1ApiOperation');
