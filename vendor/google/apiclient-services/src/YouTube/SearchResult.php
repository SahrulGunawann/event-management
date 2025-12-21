<?php


namespace Google\Service\YouTube;

class SearchResult extends \Google\Model
{
  
  public $etag;
  protected $idType = ResourceId::class;
  protected $idDataType = '';
  
  public $kind;
  protected $snippetType = SearchResultSnippet::class;
  protected $snippetDataType = '';

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setId(ResourceId $id)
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
  
  public function setSnippet(SearchResultSnippet $snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
}


class_alias(SearchResult::class, 'Google_Service_YouTube_SearchResult');
