<?php


namespace Google\Service\Sasportal;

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


class_alias(SasPortalMoveDeploymentRequest::class, 'Google_Service_Sasportal_SasPortalMoveDeploymentRequest');
