<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSSpeechPreprocessResponse extends \Google\Model
{
  
  public $cnsTestDataPath;
  
  public $cnsTrainDataPath;
  protected $prebuiltModelEvaluationMetricsType = XPSSpeechEvaluationMetrics::class;
  protected $prebuiltModelEvaluationMetricsDataType = '';
  protected $speechPreprocessStatsType = XPSSpeechPreprocessStats::class;
  protected $speechPreprocessStatsDataType = '';

  
  public function setCnsTestDataPath($cnsTestDataPath)
  {
    $this->cnsTestDataPath = $cnsTestDataPath;
  }
  
  public function getCnsTestDataPath()
  {
    return $this->cnsTestDataPath;
  }
  
  public function setCnsTrainDataPath($cnsTrainDataPath)
  {
    $this->cnsTrainDataPath = $cnsTrainDataPath;
  }
  
  public function getCnsTrainDataPath()
  {
    return $this->cnsTrainDataPath;
  }
  
  public function setPrebuiltModelEvaluationMetrics(XPSSpeechEvaluationMetrics $prebuiltModelEvaluationMetrics)
  {
    $this->prebuiltModelEvaluationMetrics = $prebuiltModelEvaluationMetrics;
  }
  
  public function getPrebuiltModelEvaluationMetrics()
  {
    return $this->prebuiltModelEvaluationMetrics;
  }
  
  public function setSpeechPreprocessStats(XPSSpeechPreprocessStats $speechPreprocessStats)
  {
    $this->speechPreprocessStats = $speechPreprocessStats;
  }
  
  public function getSpeechPreprocessStats()
  {
    return $this->speechPreprocessStats;
  }
}


class_alias(XPSSpeechPreprocessResponse::class, 'Google_Service_CloudNaturalLanguage_XPSSpeechPreprocessResponse');
