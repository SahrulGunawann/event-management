<?php


namespace Google\Service\Backupdr;

class InstanceParams extends \Google\Model
{
  
  public $resourceManagerTags;

  
  public function setResourceManagerTags($resourceManagerTags)
  {
    $this->resourceManagerTags = $resourceManagerTags;
  }
  
  public function getResourceManagerTags()
  {
    return $this->resourceManagerTags;
  }
}


class_alias(InstanceParams::class, 'Google_Service_Backupdr_InstanceParams');
