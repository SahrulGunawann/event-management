<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1DependencyEntityReference extends \Google\Model
{
  
  public $displayName;
  
  public $externalApiResourceName;
  
  public $operationResourceName;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExternalApiResourceName($externalApiResourceName)
  {
    $this->externalApiResourceName = $externalApiResourceName;
  }
  
  public function getExternalApiResourceName()
  {
    return $this->externalApiResourceName;
  }
  
  public function setOperationResourceName($operationResourceName)
  {
    $this->operationResourceName = $operationResourceName;
  }
  
  public function getOperationResourceName()
  {
    return $this->operationResourceName;
  }
}


class_alias(GoogleCloudApihubV1DependencyEntityReference::class, 'Google_Service_APIhub_GoogleCloudApihubV1DependencyEntityReference');
