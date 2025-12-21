<?php


namespace Google\Service\DisplayVideo;

class SdfUploadTask extends \Google\Model
{
  
  public $resourceName;

  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
}


class_alias(SdfUploadTask::class, 'Google_Service_DisplayVideo_SdfUploadTask');
