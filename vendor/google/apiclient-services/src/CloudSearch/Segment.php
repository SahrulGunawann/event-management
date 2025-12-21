<?php


namespace Google\Service\CloudSearch;

class Segment extends \Google\Model
{
  protected $formattingType = Formatting::class;
  protected $formattingDataType = '';
  protected $hashtagDataType = HashtagData::class;
  protected $hashtagDataDataType = '';
  protected $linkDataType = LinkData::class;
  protected $linkDataDataType = '';
  protected $searchLinkDataType = SearchLinkData::class;
  protected $searchLinkDataDataType = '';
  
  public $text;
  
  public $type;
  protected $userMentionDataType = UserMentionData::class;
  protected $userMentionDataDataType = '';

  
  public function setFormatting(Formatting $formatting)
  {
    $this->formatting = $formatting;
  }
  
  public function getFormatting()
  {
    return $this->formatting;
  }
  
  public function setHashtagData(HashtagData $hashtagData)
  {
    $this->hashtagData = $hashtagData;
  }
  
  public function getHashtagData()
  {
    return $this->hashtagData;
  }
  
  public function setLinkData(LinkData $linkData)
  {
    $this->linkData = $linkData;
  }
  
  public function getLinkData()
  {
    return $this->linkData;
  }
  
  public function setSearchLinkData(SearchLinkData $searchLinkData)
  {
    $this->searchLinkData = $searchLinkData;
  }
  
  public function getSearchLinkData()
  {
    return $this->searchLinkData;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUserMentionData(UserMentionData $userMentionData)
  {
    $this->userMentionData = $userMentionData;
  }
  
  public function getUserMentionData()
  {
    return $this->userMentionData;
  }
}


class_alias(Segment::class, 'Google_Service_CloudSearch_Segment');
