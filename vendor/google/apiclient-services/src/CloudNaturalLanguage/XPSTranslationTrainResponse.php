<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTranslationTrainResponse extends \Google\Model
{
  
  public const MODEL_TYPE_MODEL_TYPE_UNSPECIFIED = 'MODEL_TYPE_UNSPECIFIED';
  
  public const MODEL_TYPE_LEGACY = 'LEGACY';
  
  public const MODEL_TYPE_CURRENT = 'CURRENT';
  
  public $modelType;

  
  public function setModelType($modelType)
  {
    $this->modelType = $modelType;
  }
  
  public function getModelType()
  {
    return $this->modelType;
  }
}


class_alias(XPSTranslationTrainResponse::class, 'Google_Service_CloudNaturalLanguage_XPSTranslationTrainResponse');
