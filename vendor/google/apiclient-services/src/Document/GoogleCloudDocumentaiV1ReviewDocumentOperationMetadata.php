<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1ReviewDocumentOperationMetadata extends \Google\Model
{
  protected $commonMetadataType = GoogleCloudDocumentaiV1CommonOperationMetadata::class;
  protected $commonMetadataDataType = '';
  
  public $questionId;

  
  public function setCommonMetadata(GoogleCloudDocumentaiV1CommonOperationMetadata $commonMetadata)
  {
    $this->commonMetadata = $commonMetadata;
  }
  
  public function getCommonMetadata()
  {
    return $this->commonMetadata;
  }
  
  public function setQuestionId($questionId)
  {
    $this->questionId = $questionId;
  }
  
  public function getQuestionId()
  {
    return $this->questionId;
  }
}


class_alias(GoogleCloudDocumentaiV1ReviewDocumentOperationMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiV1ReviewDocumentOperationMetadata');
