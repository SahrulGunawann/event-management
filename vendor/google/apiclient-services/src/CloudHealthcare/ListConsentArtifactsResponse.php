<?php


namespace Google\Service\CloudHealthcare;

class ListConsentArtifactsResponse extends \Google\Collection
{
  protected $collection_key = 'consentArtifacts';
  protected $consentArtifactsType = ConsentArtifact::class;
  protected $consentArtifactsDataType = 'array';
  
  public $nextPageToken;

  
  public function setConsentArtifacts($consentArtifacts)
  {
    $this->consentArtifacts = $consentArtifacts;
  }
  
  public function getConsentArtifacts()
  {
    return $this->consentArtifacts;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListConsentArtifactsResponse::class, 'Google_Service_CloudHealthcare_ListConsentArtifactsResponse');
