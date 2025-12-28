<?php


namespace Google\Service\ContainerAnalysis;

class ContaineranalysisGoogleDevtoolsCloudbuildV1DeveloperConnectConfig extends \Google\Model
{
  
  public $dir;
  
  public $gitRepositoryLink;
  
  public $revision;

  
  public function setDir($dir)
  {
    $this->dir = $dir;
  }
  
  public function getDir()
  {
    return $this->dir;
  }
  
  public function setGitRepositoryLink($gitRepositoryLink)
  {
    $this->gitRepositoryLink = $gitRepositoryLink;
  }
  
  public function getGitRepositoryLink()
  {
    return $this->gitRepositoryLink;
  }
  
  public function setRevision($revision)
  {
    $this->revision = $revision;
  }
  
  public function getRevision()
  {
    return $this->revision;
  }
}


class_alias(ContaineranalysisGoogleDevtoolsCloudbuildV1DeveloperConnectConfig::class, 'Google_Service_ContainerAnalysis_ContaineranalysisGoogleDevtoolsCloudbuildV1DeveloperConnectConfig');
