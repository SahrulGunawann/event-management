<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTrainResponse extends \Google\Collection
{
  protected $collection_key = 'explanationConfigs';
  
  public $deployedModelSizeBytes;
  protected $errorAnalysisConfigsType = XPSVisionErrorAnalysisConfig::class;
  protected $errorAnalysisConfigsDataType = 'array';
  protected $evaluatedExampleSetType = XPSExampleSet::class;
  protected $evaluatedExampleSetDataType = '';
  protected $evaluationMetricsSetType = XPSEvaluationMetricsSet::class;
  protected $evaluationMetricsSetDataType = '';
  protected $explanationConfigsType = XPSResponseExplanationSpec::class;
  protected $explanationConfigsDataType = 'array';
  protected $imageClassificationTrainRespType = XPSImageClassificationTrainResponse::class;
  protected $imageClassificationTrainRespDataType = '';
  protected $imageObjectDetectionTrainRespType = XPSImageObjectDetectionModelSpec::class;
  protected $imageObjectDetectionTrainRespDataType = '';
  protected $imageSegmentationTrainRespType = XPSImageSegmentationTrainResponse::class;
  protected $imageSegmentationTrainRespDataType = '';
  
  public $modelToken;
  protected $speechTrainRespType = XPSSpeechModelSpec::class;
  protected $speechTrainRespDataType = '';
  protected $tablesTrainRespType = XPSTablesTrainResponse::class;
  protected $tablesTrainRespDataType = '';
  protected $textToSpeechTrainRespType = XPSTextToSpeechTrainResponse::class;
  protected $textToSpeechTrainRespDataType = '';
  protected $textTrainRespType = XPSTextTrainResponse::class;
  protected $textTrainRespDataType = '';
  protected $translationTrainRespType = XPSTranslationTrainResponse::class;
  protected $translationTrainRespDataType = '';
  protected $videoActionRecognitionTrainRespType = XPSVideoActionRecognitionTrainResponse::class;
  protected $videoActionRecognitionTrainRespDataType = '';
  protected $videoClassificationTrainRespType = XPSVideoClassificationTrainResponse::class;
  protected $videoClassificationTrainRespDataType = '';
  protected $videoObjectTrackingTrainRespType = XPSVideoObjectTrackingTrainResponse::class;
  protected $videoObjectTrackingTrainRespDataType = '';

  
  public function setDeployedModelSizeBytes($deployedModelSizeBytes)
  {
    $this->deployedModelSizeBytes = $deployedModelSizeBytes;
  }
  
  public function getDeployedModelSizeBytes()
  {
    return $this->deployedModelSizeBytes;
  }
  
  public function setErrorAnalysisConfigs($errorAnalysisConfigs)
  {
    $this->errorAnalysisConfigs = $errorAnalysisConfigs;
  }
  
  public function getErrorAnalysisConfigs()
  {
    return $this->errorAnalysisConfigs;
  }
  
  public function setEvaluatedExampleSet(XPSExampleSet $evaluatedExampleSet)
  {
    $this->evaluatedExampleSet = $evaluatedExampleSet;
  }
  
  public function getEvaluatedExampleSet()
  {
    return $this->evaluatedExampleSet;
  }
  
  public function setEvaluationMetricsSet(XPSEvaluationMetricsSet $evaluationMetricsSet)
  {
    $this->evaluationMetricsSet = $evaluationMetricsSet;
  }
  
  public function getEvaluationMetricsSet()
  {
    return $this->evaluationMetricsSet;
  }
  
  public function setExplanationConfigs($explanationConfigs)
  {
    $this->explanationConfigs = $explanationConfigs;
  }
  
  public function getExplanationConfigs()
  {
    return $this->explanationConfigs;
  }
  
  public function setImageClassificationTrainResp(XPSImageClassificationTrainResponse $imageClassificationTrainResp)
  {
    $this->imageClassificationTrainResp = $imageClassificationTrainResp;
  }
  
  public function getImageClassificationTrainResp()
  {
    return $this->imageClassificationTrainResp;
  }
  
  public function setImageObjectDetectionTrainResp(XPSImageObjectDetectionModelSpec $imageObjectDetectionTrainResp)
  {
    $this->imageObjectDetectionTrainResp = $imageObjectDetectionTrainResp;
  }
  
  public function getImageObjectDetectionTrainResp()
  {
    return $this->imageObjectDetectionTrainResp;
  }
  
  public function setImageSegmentationTrainResp(XPSImageSegmentationTrainResponse $imageSegmentationTrainResp)
  {
    $this->imageSegmentationTrainResp = $imageSegmentationTrainResp;
  }
  
  public function getImageSegmentationTrainResp()
  {
    return $this->imageSegmentationTrainResp;
  }
  
  public function setModelToken($modelToken)
  {
    $this->modelToken = $modelToken;
  }
  
  public function getModelToken()
  {
    return $this->modelToken;
  }
  
  public function setSpeechTrainResp(XPSSpeechModelSpec $speechTrainResp)
  {
    $this->speechTrainResp = $speechTrainResp;
  }
  
  public function getSpeechTrainResp()
  {
    return $this->speechTrainResp;
  }
  
  public function setTablesTrainResp(XPSTablesTrainResponse $tablesTrainResp)
  {
    $this->tablesTrainResp = $tablesTrainResp;
  }
  
  public function getTablesTrainResp()
  {
    return $this->tablesTrainResp;
  }
  
  public function setTextToSpeechTrainResp(XPSTextToSpeechTrainResponse $textToSpeechTrainResp)
  {
    $this->textToSpeechTrainResp = $textToSpeechTrainResp;
  }
  
  public function getTextToSpeechTrainResp()
  {
    return $this->textToSpeechTrainResp;
  }
  
  public function setTextTrainResp(XPSTextTrainResponse $textTrainResp)
  {
    $this->textTrainResp = $textTrainResp;
  }
  
  public function getTextTrainResp()
  {
    return $this->textTrainResp;
  }
  
  public function setTranslationTrainResp(XPSTranslationTrainResponse $translationTrainResp)
  {
    $this->translationTrainResp = $translationTrainResp;
  }
  
  public function getTranslationTrainResp()
  {
    return $this->translationTrainResp;
  }
  
  public function setVideoActionRecognitionTrainResp(XPSVideoActionRecognitionTrainResponse $videoActionRecognitionTrainResp)
  {
    $this->videoActionRecognitionTrainResp = $videoActionRecognitionTrainResp;
  }
  
  public function getVideoActionRecognitionTrainResp()
  {
    return $this->videoActionRecognitionTrainResp;
  }
  
  public function setVideoClassificationTrainResp(XPSVideoClassificationTrainResponse $videoClassificationTrainResp)
  {
    $this->videoClassificationTrainResp = $videoClassificationTrainResp;
  }
  
  public function getVideoClassificationTrainResp()
  {
    return $this->videoClassificationTrainResp;
  }
  
  public function setVideoObjectTrackingTrainResp(XPSVideoObjectTrackingTrainResponse $videoObjectTrackingTrainResp)
  {
    $this->videoObjectTrackingTrainResp = $videoObjectTrackingTrainResp;
  }
  
  public function getVideoObjectTrackingTrainResp()
  {
    return $this->videoObjectTrackingTrainResp;
  }
}


class_alias(XPSTrainResponse::class, 'Google_Service_CloudNaturalLanguage_XPSTrainResponse');
