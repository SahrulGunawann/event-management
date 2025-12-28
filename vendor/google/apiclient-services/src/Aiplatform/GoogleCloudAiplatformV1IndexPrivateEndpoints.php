<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1IndexPrivateEndpoints extends \Google\Collection
{
  protected $collection_key = 'pscAutomatedEndpoints';
  
  public $matchGrpcAddress;
  protected $pscAutomatedEndpointsType = GoogleCloudAiplatformV1PscAutomatedEndpoints::class;
  protected $pscAutomatedEndpointsDataType = 'array';
  
  public $serviceAttachment;

  
  public function setMatchGrpcAddress($matchGrpcAddress)
  {
    $this->matchGrpcAddress = $matchGrpcAddress;
  }
  
  public function getMatchGrpcAddress()
  {
    return $this->matchGrpcAddress;
  }
  
  public function setPscAutomatedEndpoints($pscAutomatedEndpoints)
  {
    $this->pscAutomatedEndpoints = $pscAutomatedEndpoints;
  }
  
  public function getPscAutomatedEndpoints()
  {
    return $this->pscAutomatedEndpoints;
  }
  
  public function setServiceAttachment($serviceAttachment)
  {
    $this->serviceAttachment = $serviceAttachment;
  }
  
  public function getServiceAttachment()
  {
    return $this->serviceAttachment;
  }
}


class_alias(GoogleCloudAiplatformV1IndexPrivateEndpoints::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1IndexPrivateEndpoints');
