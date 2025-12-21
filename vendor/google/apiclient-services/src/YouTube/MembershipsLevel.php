<?php


namespace Google\Service\YouTube;

class MembershipsLevel extends \Google\Model
{
  
  public $etag;
  
  public $id;
  
  public $kind;
  protected $snippetType = MembershipsLevelSnippet::class;
  protected $snippetDataType = '';

  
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
  
  public function setSnippet(MembershipsLevelSnippet $snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
}


class_alias(MembershipsLevel::class, 'Google_Service_YouTube_MembershipsLevel');
