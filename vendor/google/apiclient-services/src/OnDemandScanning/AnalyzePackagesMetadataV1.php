<?php


namespace Google\Service\OnDemandScanning;

class AnalyzePackagesMetadataV1 extends \Google\Model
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


class_alias(AnalyzePackagesMetadataV1::class, 'Google_Service_OnDemandScanning_AnalyzePackagesMetadataV1');
