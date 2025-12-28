<?php


namespace Google\Service\Dataproc;

class FallbackReason extends \Google\Model
{
  
  public $fallbackNode;
  
  public $fallbackReason;

  
  public function setFallbackNode($fallbackNode)
  {
    $this->fallbackNode = $fallbackNode;
  }
  
  public function getFallbackNode()
  {
    return $this->fallbackNode;
  }
  
  public function setFallbackReason($fallbackReason)
  {
    $this->fallbackReason = $fallbackReason;
  }
  
  public function getFallbackReason()
  {
    return $this->fallbackReason;
  }
}


class_alias(FallbackReason::class, 'Google_Service_Dataproc_FallbackReason');
