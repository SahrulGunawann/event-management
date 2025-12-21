<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelGardenSource extends \Google\Model
{
  
  public $publicModelName;
  
  public $skipHfModelCache;
  
  public $versionId;

  
  public function setPublicModelName($publicModelName)
  {
    $this->publicModelName = $publicModelName;
  }
  
  public function getPublicModelName()
  {
    return $this->publicModelName;
  }
  
  public function setSkipHfModelCache($skipHfModelCache)
  {
    $this->skipHfModelCache = $skipHfModelCache;
  }
  
  public function getSkipHfModelCache()
  {
    return $this->skipHfModelCache;
  }
  
  public function setVersionId($versionId)
  {
    $this->versionId = $versionId;
  }
  
  public function getVersionId()
  {
    return $this->versionId;
  }
}


class_alias(GoogleCloudAiplatformV1ModelGardenSource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelGardenSource');
