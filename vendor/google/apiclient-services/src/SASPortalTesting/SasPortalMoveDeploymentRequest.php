<?php


namespace Google\Service\SASPortalTesting;

class SasPortalMoveDeploymentRequest extends \Google\Model
{
  
  public $destination;

  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
}


class_alias(SasPortalMoveDeploymentRequest::class, 'Google_Service_SASPortalTesting_SasPortalMoveDeploymentRequest');
