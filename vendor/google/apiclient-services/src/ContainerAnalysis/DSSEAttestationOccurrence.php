<?php


namespace Google\Service\ContainerAnalysis;

class DSSEAttestationOccurrence extends \Google\Model
{
  protected $envelopeType = Envelope::class;
  protected $envelopeDataType = '';
  protected $statementType = InTotoStatement::class;
  protected $statementDataType = '';

  
  public function setEnvelope(Envelope $envelope)
  {
    $this->envelope = $envelope;
  }
  
  public function getEnvelope()
  {
    return $this->envelope;
  }
  
  public function setStatement(InTotoStatement $statement)
  {
    $this->statement = $statement;
  }
  
  public function getStatement()
  {
    return $this->statement;
  }
}


class_alias(DSSEAttestationOccurrence::class, 'Google_Service_ContainerAnalysis_DSSEAttestationOccurrence');
