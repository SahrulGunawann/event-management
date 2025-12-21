<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ToolAnnotations extends \Google\Model
{
  
  public $additionalHints;
  
  public $destructiveHint;
  
  public $idempotentHint;
  
  public $openWorldHint;
  
  public $readOnlyHint;
  
  public $title;

  
  public function setAdditionalHints($additionalHints)
  {
    $this->additionalHints = $additionalHints;
  }
  
  public function getAdditionalHints()
  {
    return $this->additionalHints;
  }
  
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


class_alias(GoogleCloudApihubV1ToolAnnotations::class, 'Google_Service_APIhub_GoogleCloudApihubV1ToolAnnotations');
