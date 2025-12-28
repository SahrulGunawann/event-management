<?php


namespace Google\Service\CloudHealthcare;

class ListConsentRevisionsResponse extends \Google\Collection
{
  protected $collection_key = 'consents';
  protected $consentsType = Consent::class;
  protected $consentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setConsents($consents)
  {
    $this->consents = $consents;
  }
  
  public function getConsents()
  {
    return $this->consents;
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


class_alias(ListConsentRevisionsResponse::class, 'Google_Service_CloudHealthcare_ListConsentRevisionsResponse');
