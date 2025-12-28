<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FetchFeatureValuesResponseFeatureNameValuePairList extends \Google\Collection
{
  protected $collection_key = 'features';
  protected $featuresType = GoogleCloudAiplatformV1FetchFeatureValuesResponseFeatureNameValuePairListFeatureNameValuePair::class;
  protected $featuresDataType = 'array';

  
  public function setFeatures($features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
  }
}


class_alias(GoogleCloudAiplatformV1FetchFeatureValuesResponseFeatureNameValuePairList::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FetchFeatureValuesResponseFeatureNameValuePairList');
