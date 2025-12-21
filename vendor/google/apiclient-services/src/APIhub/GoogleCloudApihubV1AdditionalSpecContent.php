<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1AdditionalSpecContent extends \Google\Model
{
  
  public const SPEC_CONTENT_TYPE_SPEC_CONTENT_TYPE_UNSPECIFIED = 'SPEC_CONTENT_TYPE_UNSPECIFIED';
  
  public const SPEC_CONTENT_TYPE_BOOSTED_SPEC_CONTENT = 'BOOSTED_SPEC_CONTENT';
  
  public const SPEC_CONTENT_TYPE_GATEWAY_OPEN_API_SPEC = 'GATEWAY_OPEN_API_SPEC';
  
  public $createTime;
  
  public $labels;
  
  public $specContentType;
  protected $specContentsType = GoogleCloudApihubV1SpecContents::class;
  protected $specContentsDataType = '';
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setSpecContentType($specContentType)
  {
    $this->specContentType = $specContentType;
  }
  
  public function getSpecContentType()
  {
    return $this->specContentType;
  }
  
  public function setSpecContents(GoogleCloudApihubV1SpecContents $specContents)
  {
    $this->specContents = $specContents;
  }
  
  public function getSpecContents()
  {
    return $this->specContents;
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


class_alias(GoogleCloudApihubV1AdditionalSpecContent::class, 'Google_Service_APIhub_GoogleCloudApihubV1AdditionalSpecContent');
