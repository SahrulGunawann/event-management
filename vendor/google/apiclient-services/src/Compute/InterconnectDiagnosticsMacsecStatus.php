<?php


namespace Google\Service\Compute;

class InterconnectDiagnosticsMacsecStatus extends \Google\Model
{
  
  public $ckn;
  
  public $operational;

  
  public function setCkn($ckn)
  {
    $this->ckn = $ckn;
  }
  
  public function getCkn()
  {
    return $this->ckn;
  }
  
  public function setOperational($operational)
  {
    $this->operational = $operational;
  }
  
  public function getOperational()
  {
    return $this->operational;
  }
}


class_alias(InterconnectDiagnosticsMacsecStatus::class, 'Google_Service_Compute_InterconnectDiagnosticsMacsecStatus');
