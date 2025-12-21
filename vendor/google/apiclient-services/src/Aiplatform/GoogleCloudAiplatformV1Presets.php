<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Presets extends \Google\Model
{
  
  public const MODALITY_MODALITY_UNSPECIFIED = 'MODALITY_UNSPECIFIED';
  
  public const MODALITY_IMAGE = 'IMAGE';
  
  public const MODALITY_TEXT = 'TEXT';
  
  public const MODALITY_TABULAR = 'TABULAR';
  
  public const QUERY_PRECISE = 'PRECISE';
  
  public const QUERY_FAST = 'FAST';
  
  public $modality;
  
  public $query;

  
  public function setModality($modality)
  {
    $this->modality = $modality;
  }
  
  public function getModality()
  {
    return $this->modality;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
}


class_alias(GoogleCloudAiplatformV1Presets::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Presets');
