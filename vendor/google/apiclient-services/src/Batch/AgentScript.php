<?php


namespace Google\Service\Batch;

class AgentScript extends \Google\Model
{
  
  public $path;
  
  public $text;

  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(AgentScript::class, 'Google_Service_Batch_AgentScript');
