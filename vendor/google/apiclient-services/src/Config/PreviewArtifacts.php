<?php


namespace Google\Service\Config;

class PreviewArtifacts extends \Google\Model
{
  
  public $artifacts;
  
  public $content;

  
  public function setArtifacts($artifacts)
  {
    $this->artifacts = $artifacts;
  }
  
  public function getArtifacts()
  {
    return $this->artifacts;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
}


class_alias(PreviewArtifacts::class, 'Google_Service_Config_PreviewArtifacts');
