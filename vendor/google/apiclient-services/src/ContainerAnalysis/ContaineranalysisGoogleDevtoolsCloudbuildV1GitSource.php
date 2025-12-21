<?php


namespace Google\Service\ContainerAnalysis;

class ContaineranalysisGoogleDevtoolsCloudbuildV1GitSource extends \Google\Model
{
  
  public $dir;
  
  public $revision;
  
  public $url;

  
  public function setDir($dir)
  {
    $this->dir = $dir;
  }
  
  public function getDir()
  {
    return $this->dir;
  }
  
  public function setRevision($revision)
  {
    $this->revision = $revision;
  }
  
  public function getRevision()
  {
    return $this->revision;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(ContaineranalysisGoogleDevtoolsCloudbuildV1GitSource::class, 'Google_Service_ContainerAnalysis_ContaineranalysisGoogleDevtoolsCloudbuildV1GitSource');
