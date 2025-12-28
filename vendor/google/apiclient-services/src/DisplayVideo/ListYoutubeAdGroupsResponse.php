<?php


namespace Google\Service\DisplayVideo;

class ListYoutubeAdGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'youtubeAdGroups';
  
  public $nextPageToken;
  protected $youtubeAdGroupsType = YoutubeAdGroup::class;
  protected $youtubeAdGroupsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setYoutubeAdGroups($youtubeAdGroups)
  {
    $this->youtubeAdGroups = $youtubeAdGroups;
  }
  
  public function getYoutubeAdGroups()
  {
    return $this->youtubeAdGroups;
  }
}


class_alias(ListYoutubeAdGroupsResponse::class, 'Google_Service_DisplayVideo_ListYoutubeAdGroupsResponse');
