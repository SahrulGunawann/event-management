<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1ProcessResponse extends \Google\Model
{
  protected $documentType = GoogleCloudDocumentaiV1Document::class;
  protected $documentDataType = '';
  protected $humanReviewStatusType = GoogleCloudDocumentaiV1HumanReviewStatus::class;
  protected $humanReviewStatusDataType = '';

  
  public function setDocument(GoogleCloudDocumentaiV1Document $document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
  
  public function setHumanReviewStatus(GoogleCloudDocumentaiV1HumanReviewStatus $humanReviewStatus)
  {
    $this->humanReviewStatus = $humanReviewStatus;
  }
  
  public function getHumanReviewStatus()
  {
    return $this->humanReviewStatus;
  }
}


class_alias(GoogleCloudDocumentaiV1ProcessResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiV1ProcessResponse');
