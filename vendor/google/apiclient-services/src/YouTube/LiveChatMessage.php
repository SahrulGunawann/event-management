<?php


namespace Google\Service\YouTube;

class LiveChatMessage extends \Google\Model
{
  protected $authorDetailsType = LiveChatMessageAuthorDetails::class;
  protected $authorDetailsDataType = '';
  
  public $etag;
  
  public $id;
  
  public $kind;
  protected $snippetType = LiveChatMessageSnippet::class;
  protected $snippetDataType = '';

  
  public function setAuthorDetails(LiveChatMessageAuthorDetails $authorDetails)
  {
    $this->authorDetails = $authorDetails;
  }
  
  public function getAuthorDetails()
  {
    return $this->authorDetails;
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
  
  public function setSnippet(LiveChatMessageSnippet $snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
}


class_alias(LiveChatMessage::class, 'Google_Service_YouTube_LiveChatMessage');
