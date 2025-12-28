<?php


namespace Google\Service\AdExchangeBuyer;

class GetPublisherProfilesByAccountIdResponse extends \Google\Collection
{
  protected $collection_key = 'profiles';
  protected $profilesType = PublisherProfileApiProto::class;
  protected $profilesDataType = 'array';

  
  public function setProfiles($profiles)
  {
    $this->profiles = $profiles;
  }
  
  public function getProfiles()
  {
    return $this->profiles;
  }
}


class_alias(GetPublisherProfilesByAccountIdResponse::class, 'Google_Service_AdExchangeBuyer_GetPublisherProfilesByAccountIdResponse');
