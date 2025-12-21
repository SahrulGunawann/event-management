<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSEvaluationMetrics extends \Google\Model
{
  
  public $annotationSpecIdToken;
  
  public $category;
  
  public $evaluatedExampleCount;
  protected $imageClassificationEvalMetricsType = XPSClassificationEvaluationMetrics::class;
  protected $imageClassificationEvalMetricsDataType = '';
  protected $imageObjectDetectionEvalMetricsType = XPSImageObjectDetectionEvaluationMetrics::class;
  protected $imageObjectDetectionEvalMetricsDataType = '';
  protected $imageSegmentationEvalMetricsType = XPSImageSegmentationEvaluationMetrics::class;
  protected $imageSegmentationEvalMetricsDataType = '';
  
  public $label;
  protected $regressionEvalMetricsType = XPSRegressionEvaluationMetrics::class;
  protected $regressionEvalMetricsDataType = '';
  protected $tablesClassificationEvalMetricsType = XPSClassificationEvaluationMetrics::class;
  protected $tablesClassificationEvalMetricsDataType = '';
  protected $tablesEvalMetricsType = XPSTablesEvaluationMetrics::class;
  protected $tablesEvalMetricsDataType = '';
  protected $textClassificationEvalMetricsType = XPSClassificationEvaluationMetrics::class;
  protected $textClassificationEvalMetricsDataType = '';
  protected $textExtractionEvalMetricsType = XPSTextExtractionEvaluationMetrics::class;
  protected $textExtractionEvalMetricsDataType = '';
  protected $textSentimentEvalMetricsType = XPSTextSentimentEvaluationMetrics::class;
  protected $textSentimentEvalMetricsDataType = '';
  protected $translationEvalMetricsType = XPSTranslationEvaluationMetrics::class;
  protected $translationEvalMetricsDataType = '';
  protected $videoActionRecognitionEvalMetricsType = XPSVideoActionRecognitionEvaluationMetrics::class;
  protected $videoActionRecognitionEvalMetricsDataType = '';
  protected $videoClassificationEvalMetricsType = XPSClassificationEvaluationMetrics::class;
  protected $videoClassificationEvalMetricsDataType = '';
  protected $videoObjectTrackingEvalMetricsType = XPSVideoObjectTrackingEvaluationMetrics::class;
  protected $videoObjectTrackingEvalMetricsDataType = '';

  
  public function setAnnotationSpecIdToken($annotationSpecIdToken)
  {
    $this->annotationSpecIdToken = $annotationSpecIdToken;
  }
  
  public function getAnnotationSpecIdToken()
  {
    return $this->annotationSpecIdToken;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setEvaluatedExampleCount($evaluatedExampleCount)
  {
    $this->evaluatedExampleCount = $evaluatedExampleCount;
  }
  
  public function getEvaluatedExampleCount()
  {
    return $this->evaluatedExampleCount;
  }
  
  public function setImageClassificationEvalMetrics(XPSClassificationEvaluationMetrics $imageClassificationEvalMetrics)
  {
    $this->imageClassificationEvalMetrics = $imageClassificationEvalMetrics;
  }
  
  public function getImageClassificationEvalMetrics()
  {
    return $this->imageClassificationEvalMetrics;
  }
  
  public function setImageObjectDetectionEvalMetrics(XPSImageObjectDetectionEvaluationMetrics $imageObjectDetectionEvalMetrics)
  {
    $this->imageObjectDetectionEvalMetrics = $imageObjectDetectionEvalMetrics;
  }
  
  public function getImageObjectDetectionEvalMetrics()
  {
    return $this->imageObjectDetectionEvalMetrics;
  }
  
  public function setImageSegmentationEvalMetrics(XPSImageSegmentationEvaluationMetrics $imageSegmentationEvalMetrics)
  {
    $this->imageSegmentationEvalMetrics = $imageSegmentationEvalMetrics;
  }
  
  public function getImageSegmentationEvalMetrics()
  {
    return $this->imageSegmentationEvalMetrics;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setRegressionEvalMetrics(XPSRegressionEvaluationMetrics $regressionEvalMetrics)
  {
    $this->regressionEvalMetrics = $regressionEvalMetrics;
  }
  
  public function getRegressionEvalMetrics()
  {
    return $this->regressionEvalMetrics;
  }
  
  public function setTablesClassificationEvalMetrics(XPSClassificationEvaluationMetrics $tablesClassificationEvalMetrics)
  {
    $this->tablesClassificationEvalMetrics = $tablesClassificationEvalMetrics;
  }
  
  public function getTablesClassificationEvalMetrics()
  {
    return $this->tablesClassificationEvalMetrics;
  }
  
  public function setTablesEvalMetrics(XPSTablesEvaluationMetrics $tablesEvalMetrics)
  {
    $this->tablesEvalMetrics = $tablesEvalMetrics;
  }
  
  public function getTablesEvalMetrics()
  {
    return $this->tablesEvalMetrics;
  }
  
  public function setTextClassificationEvalMetrics(XPSClassificationEvaluationMetrics $textClassificationEvalMetrics)
  {
    $this->textClassificationEvalMetrics = $textClassificationEvalMetrics;
  }
  
  public function getTextClassificationEvalMetrics()
  {
    return $this->textClassificationEvalMetrics;
  }
  
  public function setTextExtractionEvalMetrics(XPSTextExtractionEvaluationMetrics $textExtractionEvalMetrics)
  {
    $this->textExtractionEvalMetrics = $textExtractionEvalMetrics;
  }
  
  public function getTextExtractionEvalMetrics()
  {
    return $this->textExtractionEvalMetrics;
  }
  
  public function setTextSentimentEvalMetrics(XPSTextSentimentEvaluationMetrics $textSentimentEvalMetrics)
  {
    $this->textSentimentEvalMetrics = $textSentimentEvalMetrics;
  }
  
  public function getTextSentimentEvalMetrics()
  {
    return $this->textSentimentEvalMetrics;
  }
  
  public function setTranslationEvalMetrics(XPSTranslationEvaluationMetrics $translationEvalMetrics)
  {
    $this->translationEvalMetrics = $translationEvalMetrics;
  }
  
  public function getTranslationEvalMetrics()
  {
    return $this->translationEvalMetrics;
  }
  
  public function setVideoActionRecognitionEvalMetrics(XPSVideoActionRecognitionEvaluationMetrics $videoActionRecognitionEvalMetrics)
  {
    $this->videoActionRecognitionEvalMetrics = $videoActionRecognitionEvalMetrics;
  }
  
  public function getVideoActionRecognitionEvalMetrics()
  {
    return $this->videoActionRecognitionEvalMetrics;
  }
  
  public function setVideoClassificationEvalMetrics(XPSClassificationEvaluationMetrics $videoClassificationEvalMetrics)
  {
    $this->videoClassificationEvalMetrics = $videoClassificationEvalMetrics;
  }
  
  public function getVideoClassificationEvalMetrics()
  {
    return $this->videoClassificationEvalMetrics;
  }
  
  public function setVideoObjectTrackingEvalMetrics(XPSVideoObjectTrackingEvaluationMetrics $videoObjectTrackingEvalMetrics)
  {
    $this->videoObjectTrackingEvalMetrics = $videoObjectTrackingEvalMetrics;
  }
  
  public function getVideoObjectTrackingEvalMetrics()
  {
    return $this->videoObjectTrackingEvalMetrics;
  }
}


class_alias(XPSEvaluationMetrics::class, 'Google_Service_CloudNaturalLanguage_XPSEvaluationMetrics');
