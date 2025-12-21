<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSSpeechModelSpecSubModelSpec extends \Google\Model
{
  public const BIASING_MODEL_TYPE_BIASING_MODEL_TYPE_UNSPECIFIED = 'BIASING_MODEL_TYPE_UNSPECIFIED';
  
  public const BIASING_MODEL_TYPE_COMMAND_AND_SEARCH = 'COMMAND_AND_SEARCH';
  
  public const BIASING_MODEL_TYPE_PHONE_CALL = 'PHONE_CALL';
  
  public const BIASING_MODEL_TYPE_VIDEO = 'VIDEO';
  
  public const BIASING_MODEL_TYPE_DEFAULT = 'DEFAULT';
  
  public $biasingModelType;
  
  public $clientId;
  
  public $contextId;
  
  public $isEnhancedModel;

  
  public function setBiasingModelType($biasingModelType)
  {
    $this->biasingModelType = $biasingModelType;
  }
  
  public function getBiasingModelType()
  {
    return $this->biasingModelType;
  }
  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setContextId($contextId)
  {
    $this->contextId = $contextId;
  }
  
  public function getContextId()
  {
    return $this->contextId;
  }
  
  public function setIsEnhancedModel($isEnhancedModel)
  {
    $this->isEnhancedModel = $isEnhancedModel;
  }
  
  public function getIsEnhancedModel()
  {
    return $this->isEnhancedModel;
  }
}


class_alias(XPSSpeechModelSpecSubModelSpec::class, 'Google_Service_CloudNaturalLanguage_XPSSpeechModelSpecSubModelSpec');
