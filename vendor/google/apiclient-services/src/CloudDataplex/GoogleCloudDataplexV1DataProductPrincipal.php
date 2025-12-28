<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataProductPrincipal extends \Google\Model
{
  
  public $googleGroup;

  
  public function setGoogleGroup($googleGroup)
  {
    $this->googleGroup = $googleGroup;
  }
  
  public function getGoogleGroup()
  {
    return $this->googleGroup;
  }
}


class_alias(GoogleCloudDataplexV1DataProductPrincipal::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataProductPrincipal');
