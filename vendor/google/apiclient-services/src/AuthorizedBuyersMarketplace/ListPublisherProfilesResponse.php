<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class ListPublisherProfilesResponse extends \Google\Collection
{
  protected $collection_key = 'publisherProfiles';
  
  public $nextPageToken;
  protected $publisherProfilesType = PublisherProfile::class;
  protected $publisherProfilesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPublisherProfiles($publisherProfiles)
  {
    $this->publisherProfiles = $publisherProfiles;
  }
  
  public function getPublisherProfiles()
  {
    return $this->publisherProfiles;
  }
}


class_alias(ListPublisherProfilesResponse::class, 'Google_Service_AuthorizedBuyersMarketplace_ListPublisherProfilesResponse');
