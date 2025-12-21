<?php


namespace Google\Service\ContainerAnalysis;

class AttestationNote extends \Google\Model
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


class_alias(AttestationNote::class, 'Google_Service_ContainerAnalysis_AttestationNote');
