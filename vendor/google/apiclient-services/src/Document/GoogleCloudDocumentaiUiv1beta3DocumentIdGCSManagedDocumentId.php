<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3DocumentIdGCSManagedDocumentId extends \Google\Model
{
  
  public $cwDocId;
  
  public $gcsUri;

  
  public function setCwDocId($cwDocId)
  {
    $this->cwDocId = $cwDocId;
  }
  
  public function getCwDocId()
  {
    return $this->cwDocId;
  }
  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3DocumentIdGCSManagedDocumentId::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3DocumentIdGCSManagedDocumentId');
