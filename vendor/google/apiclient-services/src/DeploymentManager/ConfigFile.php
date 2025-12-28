<?php


namespace Google\Service\DeploymentManager;

class ConfigFile extends \Google\Model
{
  
  public $content;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
}


class_alias(ConfigFile::class, 'Google_Service_DeploymentManager_ConfigFile');
