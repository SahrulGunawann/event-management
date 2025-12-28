<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1TextMetadata extends \Google\Model
{
  
  public $languageCode;

  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1TextMetadata::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1TextMetadata');
