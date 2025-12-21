<?php


namespace Google\Service\ContainerAnalysis;

class PgpSignedAttestation extends \Google\Model
{
  public $contentType;
  public $pgpKeyId;
  public $signature;

  public function setContentType($contentType)
  {
    $this->contentType = $contentType;
  }
  public function getContentType()
  {
    return $this->contentType;
  }
  public function setPgpKeyId($pgpKeyId)
  {
    $this->pgpKeyId = $pgpKeyId;
  }
  public function getPgpKeyId()
  {
    return $this->pgpKeyId;
  }
  public function setSignature($signature)
  {
    $this->signature = $signature;
  }
  public function getSignature()
  {
    return $this->signature;
  }
}


class_alias(PgpSignedAttestation::class, 'Google_Service_ContainerAnalysis_PgpSignedAttestation');
