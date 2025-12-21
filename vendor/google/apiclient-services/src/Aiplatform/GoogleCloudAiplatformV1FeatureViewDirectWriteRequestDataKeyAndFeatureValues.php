<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureViewDirectWriteRequestDataKeyAndFeatureValues extends \Google\Collection
{
  protected $collection_key = 'features';
  protected $dataKeyType = GoogleCloudAiplatformV1FeatureViewDataKey::class;
  protected $dataKeyDataType = '';
  protected $featuresType = GoogleCloudAiplatformV1FeatureViewDirectWriteRequestDataKeyAndFeatureValuesFeature::class;
  protected $featuresDataType = 'array';

  
  public function setDataKey(GoogleCloudAiplatformV1FeatureViewDataKey $dataKey)
  {
    $this->dataKey = $dataKey;
  }
  
  public function getDataKey()
  {
    return $this->dataKey;
  }
  
  public function setFeatures($features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureViewDirectWriteRequestDataKeyAndFeatureValues::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureViewDirectWriteRequestDataKeyAndFeatureValues');
