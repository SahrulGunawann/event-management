<?php


namespace Google\Service\Sasportal;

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


class_alias(SasPortalProvisionDeploymentResponse::class, 'Google_Service_Sasportal_SasPortalProvisionDeploymentResponse');
