<?php


namespace Google\Service\DisplayVideo;

class SdfDownloadTask extends \Google\Model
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


class_alias(SdfDownloadTask::class, 'Google_Service_DisplayVideo_SdfDownloadTask');
