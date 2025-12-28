<?php


namespace Google\Service\ServiceManagement;

class OperationInfo extends \Google\Model
{
  
  public $metadataType;
  
  public $responseType;

  
  public function setMetadataType($metadataType)
  {
    $this->metadataType = $metadataType;
  }
  
  public function getMetadataType()
  {
    return $this->metadataType;
  }
  
  public function setResponseType($responseType)
  {
    $this->responseType = $responseType;
  }
  
  public function getResponseType()
  {
    return $this->responseType;
  }
}


class_alias(OperationInfo::class, 'Google_Service_ServiceManagement_OperationInfo');
