<?php


namespace Google\Service\CloudHealthcare;

class FhirFilter extends \Google\Model
{
  protected $resourcesType = Resources::class;
  protected $resourcesDataType = '';

  
  public function setResources(Resources $resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
}


class_alias(FhirFilter::class, 'Google_Service_CloudHealthcare_FhirFilter');
