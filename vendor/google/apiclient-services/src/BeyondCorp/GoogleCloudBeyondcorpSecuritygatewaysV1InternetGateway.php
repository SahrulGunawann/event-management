<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpSecuritygatewaysV1InternetGateway extends \Google\Collection
{
  protected $collection_key = 'assignedIps';
  
  public $assignedIps;

  
  public function setAssignedIps($assignedIps)
  {
    $this->assignedIps = $assignedIps;
  }
  
  public function getAssignedIps()
  {
    return $this->assignedIps;
  }
}


class_alias(GoogleCloudBeyondcorpSecuritygatewaysV1InternetGateway::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpSecuritygatewaysV1InternetGateway');
