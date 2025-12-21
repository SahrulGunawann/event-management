<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureViewDataKey extends \Google\Model
{
  protected $compositeKeyType = GoogleCloudAiplatformV1FeatureViewDataKeyCompositeKey::class;
  protected $compositeKeyDataType = '';
  
  public $key;

  
  public function setCompositeKey(GoogleCloudAiplatformV1FeatureViewDataKeyCompositeKey $compositeKey)
  {
    $this->compositeKey = $compositeKey;
  }
  
  public function getCompositeKey()
  {
    return $this->compositeKey;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureViewDataKey::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureViewDataKey');
