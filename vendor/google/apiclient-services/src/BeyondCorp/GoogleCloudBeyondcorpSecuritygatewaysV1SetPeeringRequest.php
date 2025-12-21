<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpSecuritygatewaysV1SetPeeringRequest extends \Google\Collection
{
  protected $collection_key = 'peerings';
  protected $peeringsType = GoogleCloudBeyondcorpSecuritygatewaysV1Peering::class;
  protected $peeringsDataType = 'array';
  
  public $requestId;
  
  public $validateOnly;

  
  public function setPeerings($peerings)
  {
    $this->peerings = $peerings;
  }
  
  public function getPeerings()
  {
    return $this->peerings;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(GoogleCloudBeyondcorpSecuritygatewaysV1SetPeeringRequest::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpSecuritygatewaysV1SetPeeringRequest');
