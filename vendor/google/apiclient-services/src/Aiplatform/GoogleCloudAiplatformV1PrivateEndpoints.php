<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PrivateEndpoints extends \Google\Model
{
  
  public $explainHttpUri;
  
  public $healthHttpUri;
  
  public $predictHttpUri;
  
  public $serviceAttachment;

  
  public function setExplainHttpUri($explainHttpUri)
  {
    $this->explainHttpUri = $explainHttpUri;
  }
  
  public function getExplainHttpUri()
  {
    return $this->explainHttpUri;
  }
  
  public function setHealthHttpUri($healthHttpUri)
  {
    $this->healthHttpUri = $healthHttpUri;
  }
  
  public function getHealthHttpUri()
  {
    return $this->healthHttpUri;
  }
  
  public function setPredictHttpUri($predictHttpUri)
  {
    $this->predictHttpUri = $predictHttpUri;
  }
  
  public function getPredictHttpUri()
  {
    return $this->predictHttpUri;
  }
  
  public function setServiceAttachment($serviceAttachment)
  {
    $this->serviceAttachment = $serviceAttachment;
  }
  
  public function getServiceAttachment()
  {
    return $this->serviceAttachment;
  }
}


class_alias(GoogleCloudAiplatformV1PrivateEndpoints::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PrivateEndpoints');
