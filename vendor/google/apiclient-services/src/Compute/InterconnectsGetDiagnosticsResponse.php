<?php


namespace Google\Service\Compute;

class InterconnectsGetDiagnosticsResponse extends \Google\Model
{
  protected $resultType = InterconnectDiagnostics::class;
  protected $resultDataType = '';

  
  public function setResult(InterconnectDiagnostics $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(InterconnectsGetDiagnosticsResponse::class, 'Google_Service_Compute_InterconnectsGetDiagnosticsResponse');
