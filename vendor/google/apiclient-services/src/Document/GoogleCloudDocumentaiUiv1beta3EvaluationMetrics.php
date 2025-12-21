<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3EvaluationMetrics extends \Google\Model
{
  
  public $f1Score;
  
  public $falseNegativesCount;
  
  public $falsePositivesCount;
  
  public $groundTruthDocumentCount;
  
  public $groundTruthOccurrencesCount;
  
  public $precision;
  
  public $predictedDocumentCount;
  
  public $predictedOccurrencesCount;
  
  public $recall;
  
  public $totalDocumentsCount;
  
  public $truePositivesCount;

  
  public function setF1Score($f1Score)
  {
    $this->f1Score = $f1Score;
  }
  
  public function getF1Score()
  {
    return $this->f1Score;
  }
  
  public function setFalseNegativesCount($falseNegativesCount)
  {
    $this->falseNegativesCount = $falseNegativesCount;
  }
  
  public function getFalseNegativesCount()
  {
    return $this->falseNegativesCount;
  }
  
  public function setFalsePositivesCount($falsePositivesCount)
  {
    $this->falsePositivesCount = $falsePositivesCount;
  }
  
  public function getFalsePositivesCount()
  {
    return $this->falsePositivesCount;
  }
  
  public function setGroundTruthDocumentCount($groundTruthDocumentCount)
  {
    $this->groundTruthDocumentCount = $groundTruthDocumentCount;
  }
  
  public function getGroundTruthDocumentCount()
  {
    return $this->groundTruthDocumentCount;
  }
  
  public function setGroundTruthOccurrencesCount($groundTruthOccurrencesCount)
  {
    $this->groundTruthOccurrencesCount = $groundTruthOccurrencesCount;
  }
  
  public function getGroundTruthOccurrencesCount()
  {
    return $this->groundTruthOccurrencesCount;
  }
  
  public function setPrecision($precision)
  {
    $this->precision = $precision;
  }
  
  public function getPrecision()
  {
    return $this->precision;
  }
  
  public function setPredictedDocumentCount($predictedDocumentCount)
  {
    $this->predictedDocumentCount = $predictedDocumentCount;
  }
  
  public function getPredictedDocumentCount()
  {
    return $this->predictedDocumentCount;
  }
  
  public function setPredictedOccurrencesCount($predictedOccurrencesCount)
  {
    $this->predictedOccurrencesCount = $predictedOccurrencesCount;
  }
  
  public function getPredictedOccurrencesCount()
  {
    return $this->predictedOccurrencesCount;
  }
  
  public function setRecall($recall)
  {
    $this->recall = $recall;
  }
  
  public function getRecall()
  {
    return $this->recall;
  }
  
  public function setTotalDocumentsCount($totalDocumentsCount)
  {
    $this->totalDocumentsCount = $totalDocumentsCount;
  }
  
  public function getTotalDocumentsCount()
  {
    return $this->totalDocumentsCount;
  }
  
  public function setTruePositivesCount($truePositivesCount)
  {
    $this->truePositivesCount = $truePositivesCount;
  }
  
  public function getTruePositivesCount()
  {
    return $this->truePositivesCount;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3EvaluationMetrics::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3EvaluationMetrics');
