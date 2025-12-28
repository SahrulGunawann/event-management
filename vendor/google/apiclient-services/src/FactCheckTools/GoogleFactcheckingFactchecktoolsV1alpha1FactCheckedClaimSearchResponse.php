<?php


namespace Google\Service\FactCheckTools;

class GoogleFactcheckingFactchecktoolsV1alpha1FactCheckedClaimSearchResponse extends \Google\Collection
{
  protected $collection_key = 'claims';
  protected $claimsType = GoogleFactcheckingFactchecktoolsV1alpha1Claim::class;
  protected $claimsDataType = 'array';
  
  public $nextPageToken;

  
  public function setClaims($claims)
  {
    $this->claims = $claims;
  }
  
  public function getClaims()
  {
    return $this->claims;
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


class_alias(GoogleFactcheckingFactchecktoolsV1alpha1FactCheckedClaimSearchResponse::class, 'Google_Service_FactCheckTools_GoogleFactcheckingFactchecktoolsV1alpha1FactCheckedClaimSearchResponse');
