<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1EvaluationCounters extends \Google\Model
{
  
  public $evaluatedDocumentsCount;
  
  public $failedDocumentsCount;
  
  public $inputDocumentsCount;
  
  public $invalidDocumentsCount;

  
  public function setEvaluatedDocumentsCount($evaluatedDocumentsCount)
  {
    $this->evaluatedDocumentsCount = $evaluatedDocumentsCount;
  }
  
  public function getEvaluatedDocumentsCount()
  {
    return $this->evaluatedDocumentsCount;
  }
  
  public function setFailedDocumentsCount($failedDocumentsCount)
  {
    $this->failedDocumentsCount = $failedDocumentsCount;
  }
  
  public function getFailedDocumentsCount()
  {
    return $this->failedDocumentsCount;
  }
  
  public function setInputDocumentsCount($inputDocumentsCount)
  {
    $this->inputDocumentsCount = $inputDocumentsCount;
  }
  
  public function getInputDocumentsCount()
  {
    return $this->inputDocumentsCount;
  }
  
  public function setInvalidDocumentsCount($invalidDocumentsCount)
  {
    $this->invalidDocumentsCount = $invalidDocumentsCount;
  }
  
  public function getInvalidDocumentsCount()
  {
    return $this->invalidDocumentsCount;
  }
}


class_alias(GoogleCloudDocumentaiV1EvaluationCounters::class, 'Google_Service_Document_GoogleCloudDocumentaiV1EvaluationCounters');
