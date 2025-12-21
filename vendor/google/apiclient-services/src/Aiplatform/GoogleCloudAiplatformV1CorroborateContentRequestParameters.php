<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CorroborateContentRequestParameters extends \Google\Model
{
  
  public $citationThreshold;

  public function setCitationThreshold($citationThreshold)
  {
    $this->citationThreshold = $citationThreshold;
  }
  public function getCitationThreshold()
  {
    return $this->citationThreshold;
  }
}


class_alias(GoogleCloudAiplatformV1CorroborateContentRequestParameters::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CorroborateContentRequestParameters');
