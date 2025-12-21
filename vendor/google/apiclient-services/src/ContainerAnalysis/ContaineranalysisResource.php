<?php


namespace Google\Service\ContainerAnalysis;

class ContaineranalysisResource extends \Google\Model
{
  protected $contentHashType = Hash::class;
  protected $contentHashDataType = '';
  public $name;
  public $uri;

  
  public function setContentHash(Hash $contentHash)
  {
    $this->contentHash = $contentHash;
  }
  
  public function getContentHash()
  {
    return $this->contentHash;
  }
  public function setName($name)
  {
    $this->name = $name;
  }
  public function getName()
  {
    return $this->name;
  }
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(ContaineranalysisResource::class, 'Google_Service_ContainerAnalysis_ContaineranalysisResource');
