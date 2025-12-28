<?php


namespace Google\Service\ContainerAnalysis;

class DSSEAttestationNote extends \Google\Model
{
  protected $hintType = DSSEHint::class;
  protected $hintDataType = '';

  
  public function setHint(DSSEHint $hint)
  {
    $this->hint = $hint;
  }
  
  public function getHint()
  {
    return $this->hint;
  }
}


class_alias(DSSEAttestationNote::class, 'Google_Service_ContainerAnalysis_DSSEAttestationNote');
