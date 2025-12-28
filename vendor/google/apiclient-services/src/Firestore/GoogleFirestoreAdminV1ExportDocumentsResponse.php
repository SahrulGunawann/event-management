<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1ExportDocumentsResponse extends \Google\Model
{
  
  public $outputUriPrefix;

  
  public function setOutputUriPrefix($outputUriPrefix)
  {
    $this->outputUriPrefix = $outputUriPrefix;
  }
  
  public function getOutputUriPrefix()
  {
    return $this->outputUriPrefix;
  }
}


class_alias(GoogleFirestoreAdminV1ExportDocumentsResponse::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1ExportDocumentsResponse');
