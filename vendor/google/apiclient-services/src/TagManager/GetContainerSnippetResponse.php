<?php


namespace Google\Service\TagManager;

class GetContainerSnippetResponse extends \Google\Model
{
  
  public $containerConfig;
  
  public $snippet;

  
  public function setContainerConfig($containerConfig)
  {
    $this->containerConfig = $containerConfig;
  }
  
  public function getContainerConfig()
  {
    return $this->containerConfig;
  }
  
  public function setSnippet($snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
}


class_alias(GetContainerSnippetResponse::class, 'Google_Service_TagManager_GetContainerSnippetResponse');
