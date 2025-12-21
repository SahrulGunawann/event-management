<?php


namespace Google\Service\CloudIdentity;

class ListInboundSamlSsoProfilesResponse extends \Google\Collection
{
  protected $collection_key = 'inboundSamlSsoProfiles';
  protected $inboundSamlSsoProfilesType = InboundSamlSsoProfile::class;
  protected $inboundSamlSsoProfilesDataType = 'array';
  
  public $nextPageToken;

  
  public function setInboundSamlSsoProfiles($inboundSamlSsoProfiles)
  {
    $this->inboundSamlSsoProfiles = $inboundSamlSsoProfiles;
  }
  
  public function getInboundSamlSsoProfiles()
  {
    return $this->inboundSamlSsoProfiles;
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


class_alias(ListInboundSamlSsoProfilesResponse::class, 'Google_Service_CloudIdentity_ListInboundSamlSsoProfilesResponse');
