<?php


namespace Google\Service\ContainerAnalysis;

class Authority extends \Google\Model
{
  protected $hintType = Hint::class;
  protected $hintDataType = '';

  
  public function setHint(Hint $hint)
  {
    $this->hint = $hint;
  }
  
  public function getHint()
  {
    return $this->hint;
  }
}


class_alias(Authority::class, 'Google_Service_ContainerAnalysis_Authority');
