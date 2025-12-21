<?php


namespace Google\Service\BinaryAuthorization;

class SigstoreSignatureCheck extends \Google\Collection
{
  protected $collection_key = 'sigstoreAuthorities';
  protected $sigstoreAuthoritiesType = SigstoreAuthority::class;
  protected $sigstoreAuthoritiesDataType = 'array';

  
  public function setSigstoreAuthorities($sigstoreAuthorities)
  {
    $this->sigstoreAuthorities = $sigstoreAuthorities;
  }
  
  public function getSigstoreAuthorities()
  {
    return $this->sigstoreAuthorities;
  }
}


class_alias(SigstoreSignatureCheck::class, 'Google_Service_BinaryAuthorization_SigstoreSignatureCheck');
