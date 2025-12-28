<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSVideoObjectTrackingTrainResponse extends \Google\Model
{
  protected $exportModelSpecType = XPSVideoExportModelSpec::class;
  protected $exportModelSpecDataType = '';
  protected $modelArtifactSpecType = XPSVideoModelArtifactSpec::class;
  protected $modelArtifactSpecDataType = '';
  
  public $trainCostNodeSeconds;

  
  public function setExportModelSpec(XPSVideoExportModelSpec $exportModelSpec)
  {
    $this->exportModelSpec = $exportModelSpec;
  }
  
  public function getExportModelSpec()
  {
    return $this->exportModelSpec;
  }
  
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


class_alias(XPSVideoObjectTrackingTrainResponse::class, 'Google_Service_CloudNaturalLanguage_XPSVideoObjectTrackingTrainResponse');
