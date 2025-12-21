<?php


namespace Google\Service\CloudSearch;

class YoutubeUserProto extends \Google\Model
{
  
  public $youtubeUserId;

  
  public function setYoutubeUserId($youtubeUserId)
  {
    $this->youtubeUserId = $youtubeUserId;
  }
  
  public function getYoutubeUserId()
  {
    return $this->youtubeUserId;
  }
}


class_alias(YoutubeUserProto::class, 'Google_Service_CloudSearch_YoutubeUserProto');
