<?php


namespace Google\Service\CloudBuild;

class Warning extends \Google\Model
{
  
  public $priority;
  
  public $text;

  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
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


class_alias(Warning::class, 'Google_Service_CloudBuild_Warning');
