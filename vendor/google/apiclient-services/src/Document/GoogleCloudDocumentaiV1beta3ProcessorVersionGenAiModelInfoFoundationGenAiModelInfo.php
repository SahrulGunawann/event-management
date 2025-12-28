<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3ProcessorVersionGenAiModelInfoFoundationGenAiModelInfo extends \Google\Model
{
  
  public $finetuningAllowed;
  
  public $minTrainLabeledDocuments;

  
  public function setFinetuningAllowed($finetuningAllowed)
  {
    $this->finetuningAllowed = $finetuningAllowed;
  }
  
  public function getFinetuningAllowed()
  {
    return $this->finetuningAllowed;
  }
  
  public function setMinTrainLabeledDocuments($minTrainLabeledDocuments)
  {
    $this->minTrainLabeledDocuments = $minTrainLabeledDocuments;
  }
  
  public function getMinTrainLabeledDocuments()
  {
    return $this->minTrainLabeledDocuments;
  }
}


class_alias(GoogleCloudDocumentaiV1beta3ProcessorVersionGenAiModelInfoFoundationGenAiModelInfo::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3ProcessorVersionGenAiModelInfoFoundationGenAiModelInfo');
