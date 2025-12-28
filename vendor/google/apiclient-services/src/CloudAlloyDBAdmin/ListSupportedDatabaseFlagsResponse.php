<?php


namespace Google\Service\CloudAlloyDBAdmin;

class ListSupportedDatabaseFlagsResponse extends \Google\Collection
{
  protected $collection_key = 'supportedDatabaseFlags';
  
  public $nextPageToken;
  protected $supportedDatabaseFlagsType = SupportedDatabaseFlag::class;
  protected $supportedDatabaseFlagsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSupportedDatabaseFlags($supportedDatabaseFlags)
  {
    $this->supportedDatabaseFlags = $supportedDatabaseFlags;
  }
  
  public function getSupportedDatabaseFlags()
  {
    return $this->supportedDatabaseFlags;
  }
}


class_alias(ListSupportedDatabaseFlagsResponse::class, 'Google_Service_CloudAlloyDBAdmin_ListSupportedDatabaseFlagsResponse');
