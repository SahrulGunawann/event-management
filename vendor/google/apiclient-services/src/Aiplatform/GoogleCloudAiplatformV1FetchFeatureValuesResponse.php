<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FetchFeatureValuesResponse extends \Google\Model
{
  protected $dataKeyType = GoogleCloudAiplatformV1FeatureViewDataKey::class;
  protected $dataKeyDataType = '';
  protected $keyValuesType = GoogleCloudAiplatformV1FetchFeatureValuesResponseFeatureNameValuePairList::class;
  protected $keyValuesDataType = '';
  
  public $protoStruct;

  
  public function setDataKey(GoogleCloudAiplatformV1FeatureViewDataKey $dataKey)
  {
    $this->dataKey = $dataKey;
  }
  
  public function getDataKey()
  {
    return $this->dataKey;
  }
  
  public function setKeyValues(GoogleCloudAiplatformV1FetchFeatureValuesResponseFeatureNameValuePairList $keyValues)
  {
    $this->keyValues = $keyValues;
  }
  
  public function getKeyValues()
  {
    return $this->keyValues;
  }
  
  public function setProtoStruct($protoStruct)
  {
    $this->protoStruct = $protoStruct;
  }
  
  public function getProtoStruct()
  {
    return $this->protoStruct;
  }
}


class_alias(GoogleCloudAiplatformV1FetchFeatureValuesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FetchFeatureValuesResponse');
