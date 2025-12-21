<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTextSentimentEvaluationMetrics extends \Google\Model
{
  protected $confusionMatrixType = XPSConfusionMatrix::class;
  protected $confusionMatrixDataType = '';
  
  public $f1Score;
  
  public $linearKappa;
  
  public $meanAbsoluteError;
  
  public $meanSquaredError;
  
  public $precision;
  
  public $quadraticKappa;
  
  public $recall;

  
  public function setConfusionMatrix(XPSConfusionMatrix $confusionMatrix)
  {
    $this->confusionMatrix = $confusionMatrix;
  }
  
  public function getConfusionMatrix()
  {
    return $this->confusionMatrix;
  }
  
  public function setF1Score($f1Score)
  {
    $this->f1Score = $f1Score;
  }
  
  public function getF1Score()
  {
    return $this->f1Score;
  }
  
  public function setLinearKappa($linearKappa)
  {
    $this->linearKappa = $linearKappa;
  }
  
  public function getLinearKappa()
  {
    return $this->linearKappa;
  }
  
  public function setMeanAbsoluteError($meanAbsoluteError)
  {
    $this->meanAbsoluteError = $meanAbsoluteError;
  }
  
  public function getMeanAbsoluteError()
  {
    return $this->meanAbsoluteError;
  }
  
  public function setMeanSquaredError($meanSquaredError)
  {
    $this->meanSquaredError = $meanSquaredError;
  }
  
  public function getMeanSquaredError()
  {
    return $this->meanSquaredError;
  }
  
  public function setPrecision($precision)
  {
    $this->precision = $precision;
  }
  
  public function getPrecision()
  {
    return $this->precision;
  }
  
  public function setQuadraticKappa($quadraticKappa)
  {
    $this->quadraticKappa = $quadraticKappa;
  }
  
  public function getQuadraticKappa()
  {
    return $this->quadraticKappa;
  }
  
  public function setRecall($recall)
  {
    $this->recall = $recall;
  }
  
  public function getRecall()
  {
    return $this->recall;
  }
}


class_alias(XPSTextSentimentEvaluationMetrics::class, 'Google_Service_CloudNaturalLanguage_XPSTextSentimentEvaluationMetrics');
