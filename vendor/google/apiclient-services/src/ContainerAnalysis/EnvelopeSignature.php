<?php


namespace Google\Service\ContainerAnalysis;

class EnvelopeSignature extends \Google\Model
{
  
  public $keyid;
  
  public $sig;

  
  public function setKeyid($keyid)
  {
    $this->keyid = $keyid;
  }
  
  public function getKeyid()
  {
    return $this->keyid;
  }
  
  public function setSig($sig)
  {
    $this->sig = $sig;
  }
  
  public function getSig()
  {
    return $this->sig;
  }
}


class_alias(EnvelopeSignature::class, 'Google_Service_ContainerAnalysis_EnvelopeSignature');
