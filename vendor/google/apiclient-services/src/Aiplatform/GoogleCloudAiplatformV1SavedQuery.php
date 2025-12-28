<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SavedQuery extends \Google\Model
{
  
  public $annotationFilter;
  
  public $annotationSpecCount;
  
  public $createTime;
  
  public $displayName;
  
  public $etag;
  
  public $metadata;
  
  public $name;
  
  public $problemType;
  
  public $supportAutomlTraining;
  
  public $updateTime;

  
  public function setAnnotationFilter($annotationFilter)
  {
    $this->annotationFilter = $annotationFilter;
  }
  
  public function getAnnotationFilter()
  {
    return $this->annotationFilter;
  }
  
  public function setAnnotationSpecCount($annotationSpecCount)
  {
    $this->annotationSpecCount = $annotationSpecCount;
  }
  
  public function getAnnotationSpecCount()
  {
    return $this->annotationSpecCount;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProblemType($problemType)
  {
    $this->problemType = $problemType;
  }
  
  public function getProblemType()
  {
    return $this->problemType;
  }
  
  public function setSupportAutomlTraining($supportAutomlTraining)
  {
    $this->supportAutomlTraining = $supportAutomlTraining;
  }
  
  public function getSupportAutomlTraining()
  {
    return $this->supportAutomlTraining;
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


class_alias(GoogleCloudAiplatformV1SavedQuery::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SavedQuery');
