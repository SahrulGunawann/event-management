<?php


namespace Google\Service\CloudFunctions;

class GoogleCloudFunctionsV2LocationMetadata extends \Google\Collection
{
  protected $collection_key = 'environments';
  
  public $environments;

  
  public function setEnvironments($environments)
  {
    $this->environments = $environments;
  }
  
  public function getEnvironments()
  {
    return $this->environments;
  }
}


class_alias(GoogleCloudFunctionsV2LocationMetadata::class, 'Google_Service_CloudFunctions_GoogleCloudFunctionsV2LocationMetadata');
