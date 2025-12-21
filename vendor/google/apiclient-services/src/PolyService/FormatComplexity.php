<?php


namespace Google\Service\PolyService;

class FormatComplexity extends \Google\Model
{
  
  public $lodHint;
  
  public $triangleCount;

  
  public function setLodHint($lodHint)
  {
    $this->lodHint = $lodHint;
  }
  
  public function getLodHint()
  {
    return $this->lodHint;
  }
  
  public function setTriangleCount($triangleCount)
  {
    $this->triangleCount = $triangleCount;
  }
  
  public function getTriangleCount()
  {
    return $this->triangleCount;
  }
}


class_alias(FormatComplexity::class, 'Google_Service_PolyService_FormatComplexity');
