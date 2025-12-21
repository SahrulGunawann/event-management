<?php


namespace Google\Service\Compute;

class InstanceParams extends \Google\Model
{
  protected $requestValidForDurationType = Duration::class;
  protected $requestValidForDurationDataType = '';
  
  public $resourceManagerTags;

  
  public function setRequestValidForDuration(Duration $requestValidForDuration)
  {
    $this->requestValidForDuration = $requestValidForDuration;
  }
  
  public function getRequestValidForDuration()
  {
    return $this->requestValidForDuration;
  }
  
  public function setResourceManagerTags($resourceManagerTags)
  {
    $this->resourceManagerTags = $resourceManagerTags;
  }
  
  public function getResourceManagerTags()
  {
    return $this->resourceManagerTags;
  }
}


class_alias(InstanceParams::class, 'Google_Service_Compute_InstanceParams');
