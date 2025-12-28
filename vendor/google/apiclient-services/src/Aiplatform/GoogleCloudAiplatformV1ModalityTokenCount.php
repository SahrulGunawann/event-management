<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModalityTokenCount extends \Google\Model
{
  
  public const MODALITY_MODALITY_UNSPECIFIED = 'MODALITY_UNSPECIFIED';
  
  public const MODALITY_TEXT = 'TEXT';
  
  public const MODALITY_IMAGE = 'IMAGE';
  
  public const MODALITY_VIDEO = 'VIDEO';
  
  public const MODALITY_AUDIO = 'AUDIO';
  
  public const MODALITY_DOCUMENT = 'DOCUMENT';
  
  public $modality;
  
  public $tokenCount;

  
  public function setModality($modality)
  {
    $this->modality = $modality;
  }
  
  public function getModality()
  {
    return $this->modality;
  }
  
  public function setTokenCount($tokenCount)
  {
    $this->tokenCount = $tokenCount;
  }
  
  public function getTokenCount()
  {
    return $this->tokenCount;
  }
}


class_alias(GoogleCloudAiplatformV1ModalityTokenCount::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModalityTokenCount');
