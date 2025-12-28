<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1APIProductAssociation extends \Google\Model
{
  
  public $apiproduct;
  
  public $status;

  
  public function setApiproduct($apiproduct)
  {
    $this->apiproduct = $apiproduct;
  }
  
  public function getApiproduct()
  {
    return $this->apiproduct;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GoogleCloudApigeeV1APIProductAssociation::class, 'Google_Service_Apigee_GoogleCloudApigeeV1APIProductAssociation');
