<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1InstanceDeploymentStatusDeployedRevision extends \Google\Model
{
  
  public $percentage;
  
  public $revision;

  
  public function setPercentage($percentage)
  {
    $this->percentage = $percentage;
  }
  
  public function getPercentage()
  {
    return $this->percentage;
  }
  
  public function setRevision($revision)
  {
    $this->revision = $revision;
  }
  
  public function getRevision()
  {
    return $this->revision;
  }
}


class_alias(GoogleCloudApigeeV1InstanceDeploymentStatusDeployedRevision::class, 'Google_Service_Apigee_GoogleCloudApigeeV1InstanceDeploymentStatusDeployedRevision');
