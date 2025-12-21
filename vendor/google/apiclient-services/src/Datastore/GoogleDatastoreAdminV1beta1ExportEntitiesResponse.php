<?php


namespace Google\Service\Datastore;

class GoogleDatastoreAdminV1beta1ExportEntitiesResponse extends \Google\Model
{
  
  public $outputUrl;

  
  public function setOutputUrl($outputUrl)
  {
    $this->outputUrl = $outputUrl;
  }
  
  public function getOutputUrl()
  {
    return $this->outputUrl;
  }
}


class_alias(GoogleDatastoreAdminV1beta1ExportEntitiesResponse::class, 'Google_Service_Datastore_GoogleDatastoreAdminV1beta1ExportEntitiesResponse');
