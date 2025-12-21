<?php


namespace Google\Service\OnDemandScanning;

class AnalyzePackagesMetadata extends \Google\Model
{
  
  public $createTime;
  
  public $resourceUri;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setResourceUri($resourceUri)
  {
    $this->resourceUri = $resourceUri;
  }
  
  public function getResourceUri()
  {
    return $this->resourceUri;
  }
}


class_alias(AnalyzePackagesMetadata::class, 'Google_Service_OnDemandScanning_AnalyzePackagesMetadata');
