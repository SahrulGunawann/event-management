<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SearchEntryPoint extends \Google\Model
{
  
  public $renderedContent;
  
  public $sdkBlob;

  
  public function setRenderedContent($renderedContent)
  {
    $this->renderedContent = $renderedContent;
  }
  
  public function getRenderedContent()
  {
    return $this->renderedContent;
  }
  
  public function setSdkBlob($sdkBlob)
  {
    $this->sdkBlob = $sdkBlob;
  }
  
  public function getSdkBlob()
  {
    return $this->sdkBlob;
  }
}


class_alias(GoogleCloudAiplatformV1SearchEntryPoint::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SearchEntryPoint');
