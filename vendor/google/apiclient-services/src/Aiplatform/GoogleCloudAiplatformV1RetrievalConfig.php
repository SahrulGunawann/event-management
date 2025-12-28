<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RetrievalConfig extends \Google\Model
{
  
  public $languageCode;
  protected $latLngType = GoogleTypeLatLng::class;
  protected $latLngDataType = '';

  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setLatLng(GoogleTypeLatLng $latLng)
  {
    $this->latLng = $latLng;
  }
  
  public function getLatLng()
  {
    return $this->latLng;
  }
}


class_alias(GoogleCloudAiplatformV1RetrievalConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RetrievalConfig');
