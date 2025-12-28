<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FetchFeatureValuesRequest extends \Google\Model
{
  
  public const DATA_FORMAT_FEATURE_VIEW_DATA_FORMAT_UNSPECIFIED = 'FEATURE_VIEW_DATA_FORMAT_UNSPECIFIED';
  
  public const DATA_FORMAT_KEY_VALUE = 'KEY_VALUE';
  
  public const DATA_FORMAT_PROTO_STRUCT = 'PROTO_STRUCT';
  
  public $dataFormat;
  protected $dataKeyType = GoogleCloudAiplatformV1FeatureViewDataKey::class;
  protected $dataKeyDataType = '';

  
  public function setDataFormat($dataFormat)
  {
    $this->dataFormat = $dataFormat;
  }
  
  public function getDataFormat()
  {
    return $this->dataFormat;
  }
  
  public function setDataKey(GoogleCloudAiplatformV1FeatureViewDataKey $dataKey)
  {
    $this->dataKey = $dataKey;
  }
  
  public function getDataKey()
  {
    return $this->dataKey;
  }
}


class_alias(GoogleCloudAiplatformV1FetchFeatureValuesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FetchFeatureValuesRequest');
