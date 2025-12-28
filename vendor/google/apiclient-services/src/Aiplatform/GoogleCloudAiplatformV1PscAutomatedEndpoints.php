<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PscAutomatedEndpoints extends \Google\Model
{
  
  public $matchAddress;
  
  public $network;
  
  public $projectId;

  
  public function setMatchAddress($matchAddress)
  {
    $this->matchAddress = $matchAddress;
  }
  
  public function getMatchAddress()
  {
    return $this->matchAddress;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
}


class_alias(GoogleCloudAiplatformV1PscAutomatedEndpoints::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PscAutomatedEndpoints');
