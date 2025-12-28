<?php


namespace Google\Service\YouTube;

class MembershipsLevelSnippet extends \Google\Model
{
  
  public $creatorChannelId;
  protected $levelDetailsType = LevelDetails::class;
  protected $levelDetailsDataType = '';

  
  public function setCreatorChannelId($creatorChannelId)
  {
    $this->creatorChannelId = $creatorChannelId;
  }
  
  public function getCreatorChannelId()
  {
    return $this->creatorChannelId;
  }
  
  public function setLevelDetails(LevelDetails $levelDetails)
  {
    $this->levelDetails = $levelDetails;
  }
  
  public function getLevelDetails()
  {
    return $this->levelDetails;
  }
}


class_alias(MembershipsLevelSnippet::class, 'Google_Service_YouTube_MembershipsLevelSnippet');
