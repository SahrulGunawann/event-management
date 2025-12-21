<?php


namespace Google\Service\ToolResults;

class GraphicsStatsBucket extends \Google\Model
{
  
  public $frameCount;
  
  public $renderMillis;

  
  public function setFrameCount($frameCount)
  {
    $this->frameCount = $frameCount;
  }
  
  public function getFrameCount()
  {
    return $this->frameCount;
  }
  
  public function setRenderMillis($renderMillis)
  {
    $this->renderMillis = $renderMillis;
  }
  
  public function getRenderMillis()
  {
    return $this->renderMillis;
  }
}


class_alias(GraphicsStatsBucket::class, 'Google_Service_ToolResults_GraphicsStatsBucket');
