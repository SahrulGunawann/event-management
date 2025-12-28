<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DatasetVersion extends \Google\Model
{
  
  public $bigQueryDatasetName;
  
  public $createTime;
  
  public $displayName;
  
  public $etag;
  
  public $metadata;
  
  public $modelReference;
  
  public $name;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $updateTime;

  
  public function setBigQueryDatasetName($bigQueryDatasetName)
  {
    $this->bigQueryDatasetName = $bigQueryDatasetName;
  }
  
  public function getBigQueryDatasetName()
  {
    return $this->bigQueryDatasetName;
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
  
  public function setModelReference($modelReference)
  {
    $this->modelReference = $modelReference;
  }
  
  public function getModelReference()
  {
    return $this->modelReference;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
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


class_alias(GoogleCloudAiplatformV1DatasetVersion::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DatasetVersion');
