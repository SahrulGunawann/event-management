<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReadTensorboardUsageResponsePerMonthUsageData extends \Google\Collection
{
  protected $collection_key = 'userUsageData';
  protected $userUsageDataType = GoogleCloudAiplatformV1ReadTensorboardUsageResponsePerUserUsageData::class;
  protected $userUsageDataDataType = 'array';

  
  public function setUserUsageData($userUsageData)
  {
    $this->userUsageData = $userUsageData;
  }
  
  public function getUserUsageData()
  {
    return $this->userUsageData;
  }
}


class_alias(GoogleCloudAiplatformV1ReadTensorboardUsageResponsePerMonthUsageData::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReadTensorboardUsageResponsePerMonthUsageData');
