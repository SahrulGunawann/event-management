<?php


namespace Google\Service\CloudIdentity;

class ListInboundOidcSsoProfilesResponse extends \Google\Collection
{
  protected $collection_key = 'inboundOidcSsoProfiles';
  protected $inboundOidcSsoProfilesType = InboundOidcSsoProfile::class;
  protected $inboundOidcSsoProfilesDataType = 'array';
  
  public $nextPageToken;

  
  public function setInboundOidcSsoProfiles($inboundOidcSsoProfiles)
  {
    $this->inboundOidcSsoProfiles = $inboundOidcSsoProfiles;
  }
  
  public function getInboundOidcSsoProfiles()
  {
    return $this->inboundOidcSsoProfiles;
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


class_alias(ListInboundOidcSsoProfilesResponse::class, 'Google_Service_CloudIdentity_ListInboundOidcSsoProfilesResponse');
