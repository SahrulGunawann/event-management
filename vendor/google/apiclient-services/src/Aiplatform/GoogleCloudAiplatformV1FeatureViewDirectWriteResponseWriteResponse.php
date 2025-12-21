<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureViewDirectWriteResponseWriteResponse extends \Google\Model
{
  protected $dataKeyType = GoogleCloudAiplatformV1FeatureViewDataKey::class;
  protected $dataKeyDataType = '';
  
  public $onlineStoreWriteTime;

  
  public function setDataKey(GoogleCloudAiplatformV1FeatureViewDataKey $dataKey)
  {
    $this->dataKey = $dataKey;
  }
  
  public function getDataKey()
  {
    return $this->dataKey;
  }
  
  public function setOnlineStoreWriteTime($onlineStoreWriteTime)
  {
    $this->onlineStoreWriteTime = $onlineStoreWriteTime;
  }
  
  public function getOnlineStoreWriteTime()
  {
    return $this->onlineStoreWriteTime;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureViewDirectWriteResponseWriteResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureViewDirectWriteResponseWriteResponse');
