<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSVideoClassificationTrainResponse extends \Google\Model
{
  protected $modelArtifactSpecType = XPSVideoModelArtifactSpec::class;
  protected $modelArtifactSpecDataType = '';
  
  public $trainCostNodeSeconds;

  
  public function setModelArtifactSpec(XPSVideoModelArtifactSpec $modelArtifactSpec)
  {
    $this->modelArtifactSpec = $modelArtifactSpec;
  }
  
  public function getModelArtifactSpec()
  {
    return $this->modelArtifactSpec;
  }
  
  public function setTrainCostNodeSeconds($trainCostNodeSeconds)
  {
    $this->trainCostNodeSeconds = $trainCostNodeSeconds;
  }
  
  public function getTrainCostNodeSeconds()
  {
    return $this->trainCostNodeSeconds;
  }
}


class_alias(XPSVideoClassificationTrainResponse::class, 'Google_Service_CloudNaturalLanguage_XPSVideoClassificationTrainResponse');
