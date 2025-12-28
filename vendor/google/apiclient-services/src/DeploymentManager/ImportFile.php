<?php


namespace Google\Service\DeploymentManager;

class ImportFile extends \Google\Model
{
  
  public $content;
  
  public $name;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ImportFile::class, 'Google_Service_DeploymentManager_ImportFile');
