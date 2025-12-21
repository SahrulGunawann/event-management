<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpec extends \Google\Model
{
  protected $configsType = GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpecSliceConfig::class;
  protected $configsDataType = 'map';

  
  public function setConfigs($configs)
  {
    $this->configs = $configs;
  }
  
  public function getConfigs()
  {
    return $this->configs;
  }
}


class_alias(GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpec');
