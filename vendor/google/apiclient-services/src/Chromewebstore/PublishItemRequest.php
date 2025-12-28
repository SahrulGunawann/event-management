<?php


namespace Google\Service\Chromewebstore;

class PublishItemRequest extends \Google\Collection
{
  
  public const PUBLISH_TYPE_PUBLISH_TYPE_UNSPECIFIED = 'PUBLISH_TYPE_UNSPECIFIED';
  
  public const PUBLISH_TYPE_DEFAULT_PUBLISH = 'DEFAULT_PUBLISH';
  
  public const PUBLISH_TYPE_STAGED_PUBLISH = 'STAGED_PUBLISH';
  protected $collection_key = 'deployInfos';
  protected $deployInfosType = DeployInfo::class;
  protected $deployInfosDataType = 'array';
  
  public $publishType;
  
  public $skipReview;

  
  public function setDeployInfos($deployInfos)
  {
    $this->deployInfos = $deployInfos;
  }
  
  public function getDeployInfos()
  {
    return $this->deployInfos;
  }
  
  public function setPublishType($publishType)
  {
    $this->publishType = $publishType;
  }
  
  public function getPublishType()
  {
    return $this->publishType;
  }
  
  public function setSkipReview($skipReview)
  {
    $this->skipReview = $skipReview;
  }
  
  public function getSkipReview()
  {
    return $this->skipReview;
  }
}


class_alias(PublishItemRequest::class, 'Google_Service_Chromewebstore_PublishItemRequest');
