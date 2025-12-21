<?php


namespace Google\Service\CloudRun;

class GoogleDevtoolsCloudbuildV1Dependency extends \Google\Model
{
  
  public $empty;
  protected $gitSourceType = GoogleDevtoolsCloudbuildV1GitSourceDependency::class;
  protected $gitSourceDataType = '';

  
  public function setEmpty($empty)
  {
    $this->empty = $empty;
  }
  
  public function getEmpty()
  {
    return $this->empty;
  }
  
  public function setGitSource(GoogleDevtoolsCloudbuildV1GitSourceDependency $gitSource)
  {
    $this->gitSource = $gitSource;
  }
  
  public function getGitSource()
  {
    return $this->gitSource;
  }
}


class_alias(GoogleDevtoolsCloudbuildV1Dependency::class, 'Google_Service_CloudRun_GoogleDevtoolsCloudbuildV1Dependency');
