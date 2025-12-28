<?php


namespace Google\Service\Connectors;

class ToolAnnotations extends \Google\Model
{
  
  public $destructiveHint;
  
  public $idempotentHint;
  
  public $openWorldHint;
  
  public $readOnlyHint;
  
  public $title;

  
  public function setDestructiveHint($destructiveHint)
  {
    $this->destructiveHint = $destructiveHint;
  }
  
  public function getDestructiveHint()
  {
    return $this->destructiveHint;
  }
  
  public function setIdempotentHint($idempotentHint)
  {
    $this->idempotentHint = $idempotentHint;
  }
  
  public function getIdempotentHint()
  {
    return $this->idempotentHint;
  }
  
  public function setOpenWorldHint($openWorldHint)
  {
    $this->openWorldHint = $openWorldHint;
  }
  
  public function getOpenWorldHint()
  {
    return $this->openWorldHint;
  }
  
  public function setReadOnlyHint($readOnlyHint)
  {
    $this->readOnlyHint = $readOnlyHint;
  }
  
  public function getReadOnlyHint()
  {
    return $this->readOnlyHint;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(ToolAnnotations::class, 'Google_Service_Connectors_ToolAnnotations');
