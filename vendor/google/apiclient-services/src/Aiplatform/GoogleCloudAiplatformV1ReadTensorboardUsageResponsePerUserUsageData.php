<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReadTensorboardUsageResponsePerUserUsageData extends \Google\Model
{
  
  public $username;
  
  public $viewCount;

  
  public function setUsername($username)
  {
    $this->username = $username;
  }
  
  public function getUsername()
  {
    return $this->username;
  }
  
  public function setViewCount($viewCount)
  {
    $this->viewCount = $viewCount;
  }
  
  public function getViewCount()
  {
    return $this->viewCount;
  }
}


class_alias(GoogleCloudAiplatformV1ReadTensorboardUsageResponsePerUserUsageData::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReadTensorboardUsageResponsePerUserUsageData');
