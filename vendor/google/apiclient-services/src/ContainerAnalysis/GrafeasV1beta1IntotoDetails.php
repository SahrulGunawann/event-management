<?php


namespace Google\Service\ContainerAnalysis;

class GrafeasV1beta1IntotoDetails extends \Google\Collection
{
  protected $collection_key = 'signatures';
  protected $signaturesType = GrafeasV1beta1IntotoSignature::class;
  protected $signaturesDataType = 'array';
  protected $signedType = Link::class;
  protected $signedDataType = '';

  
  public function setSignatures($signatures)
  {
    $this->signatures = $signatures;
  }
  
  public function getSignatures()
  {
    return $this->signatures;
  }
  
  public function setSigned(Link $signed)
  {
    $this->signed = $signed;
  }
  
  public function getSigned()
  {
    return $this->signed;
  }
}


class_alias(GrafeasV1beta1IntotoDetails::class, 'Google_Service_ContainerAnalysis_GrafeasV1beta1IntotoDetails');
