<?php


namespace Google\Service\SASPortalTesting;

class SasPortalDeploymentAssociation extends \Google\Model
{
  
  public $gcpProjectId;
  
  public $userId;

  
  public function setGcpProjectId($gcpProjectId)
  {
    $this->gcpProjectId = $gcpProjectId;
  }
  
  public function getGcpProjectId()
  {
    return $this->gcpProjectId;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(SasPortalDeploymentAssociation::class, 'Google_Service_SASPortalTesting_SasPortalDeploymentAssociation');
