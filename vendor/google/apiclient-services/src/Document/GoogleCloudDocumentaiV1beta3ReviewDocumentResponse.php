<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3ReviewDocumentResponse extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_REJECTED = 'REJECTED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public $gcsDestination;
  
  public $rejectionReason;
  
  public $state;

  
  public function setGcsDestination($gcsDestination)
  {
    $this->gcsDestination = $gcsDestination;
  }
  
  public function getGcsDestination()
  {
    return $this->gcsDestination;
  }
  
  public function setRejectionReason($rejectionReason)
  {
    $this->rejectionReason = $rejectionReason;
  }
  
  public function getRejectionReason()
  {
    return $this->rejectionReason;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudDocumentaiV1beta3ReviewDocumentResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3ReviewDocumentResponse');
