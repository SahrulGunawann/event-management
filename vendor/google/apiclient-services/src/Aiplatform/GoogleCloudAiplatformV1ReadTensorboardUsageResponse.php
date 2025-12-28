<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReadTensorboardUsageResponse extends \Google\Model
{
  protected $monthlyUsageDataType = GoogleCloudAiplatformV1ReadTensorboardUsageResponsePerMonthUsageData::class;
  protected $monthlyUsageDataDataType = 'map';

  
  public function setMonthlyUsageData($monthlyUsageData)
  {
    $this->monthlyUsageData = $monthlyUsageData;
  }
  
  public function getMonthlyUsageData()
  {
    return $this->monthlyUsageData;
  }
}


class_alias(GoogleCloudAiplatformV1ReadTensorboardUsageResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReadTensorboardUsageResponse');
