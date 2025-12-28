<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1EvaluateProcessorVersionRequest extends \Google\Model
{
  protected $evaluationDocumentsType = GoogleCloudDocumentaiV1BatchDocumentsInputConfig::class;
  protected $evaluationDocumentsDataType = '';

  
  public function setEvaluationDocuments(GoogleCloudDocumentaiV1BatchDocumentsInputConfig $evaluationDocuments)
  {
    $this->evaluationDocuments = $evaluationDocuments;
  }
  
  public function getEvaluationDocuments()
  {
    return $this->evaluationDocuments;
  }
}


class_alias(GoogleCloudDocumentaiV1EvaluateProcessorVersionRequest::class, 'Google_Service_Document_GoogleCloudDocumentaiV1EvaluateProcessorVersionRequest');
