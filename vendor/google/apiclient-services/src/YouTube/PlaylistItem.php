<?php


namespace Google\Service\YouTube;

class PlaylistItem extends \Google\Model
{
  protected $contentDetailsType = PlaylistItemContentDetails::class;
  protected $contentDetailsDataType = '';
  
  public $etag;
  
  public $id;
  
  public $kind;
  protected $snippetType = PlaylistItemSnippet::class;
  protected $snippetDataType = '';
  protected $statusType = PlaylistItemStatus::class;
  protected $statusDataType = '';

  
  public function setContentDetails(PlaylistItemContentDetails $contentDetails)
  {
    $this->contentDetails = $contentDetails;
  }
  
  public function getContentDetails()
  {
    return $this->contentDetails;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSnippet(PlaylistItemSnippet $snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
  
  public function setStatus(PlaylistItemStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(PlaylistItem::class, 'Google_Service_YouTube_PlaylistItem');
