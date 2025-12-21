<?php


namespace Google\Service\SASPortalTesting;

class SasPortalProvisionDeploymentResponse extends \Google\Model
{
  
  public $errorMessage;

  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
}


class_alias(SasPortalProvisionDeploymentResponse::class, 'Google_Service_SASPortalTesting_SasPortalProvisionDeploymentResponse');
