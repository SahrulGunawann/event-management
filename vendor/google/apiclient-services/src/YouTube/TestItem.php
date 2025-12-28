<?php


namespace Google\Service\YouTube;

class TestItem extends \Google\Model
{
  
  public $etag;
  
  public $featuredPart;
  
  public $gaia;
  
  public $id;
  protected $snippetType = TestItemTestItemSnippet::class;
  protected $snippetDataType = '';

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setFeaturedPart($featuredPart)
  {
    $this->featuredPart = $featuredPart;
  }
  
  public function getFeaturedPart()
  {
    return $this->featuredPart;
  }
  
  public function setGaia($gaia)
  {
    $this->gaia = $gaia;
  }
  
  public function getGaia()
  {
    return $this->gaia;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setSnippet(TestItemTestItemSnippet $snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
}


class_alias(TestItem::class, 'Google_Service_YouTube_TestItem');
