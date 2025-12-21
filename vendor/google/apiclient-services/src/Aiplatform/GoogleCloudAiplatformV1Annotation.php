<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Annotation extends \Google\Model
{
  protected $annotationSourceType = GoogleCloudAiplatformV1UserActionReference::class;
  protected $annotationSourceDataType = '';
  
  public $createTime;
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $payload;
  
  public $payloadSchemaUri;
  
  public $updateTime;

  
  public function setAnnotationSource(GoogleCloudAiplatformV1UserActionReference $annotationSource)
  {
    $this->annotationSource = $annotationSource;
  }
  
  public function getAnnotationSource()
  {
    return $this->annotationSource;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setPayloadSchemaUri($payloadSchemaUri)
  {
    $this->payloadSchemaUri = $payloadSchemaUri;
  }
  
  public function getPayloadSchemaUri()
  {
    return $this->payloadSchemaUri;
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


class_alias(GoogleCloudAiplatformV1Annotation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Annotation');
