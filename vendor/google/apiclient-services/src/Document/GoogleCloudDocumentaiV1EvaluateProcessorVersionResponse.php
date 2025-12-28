<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1EvaluateProcessorVersionResponse extends \Google\Model
{
  
  public $evaluation;

  
  public function setEvaluation($evaluation)
  {
    $this->evaluation = $evaluation;
  }
  
  public function getEvaluation()
  {
    return $this->evaluation;
  }
}


class_alias(GoogleCloudDocumentaiV1EvaluateProcessorVersionResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiV1EvaluateProcessorVersionResponse');
