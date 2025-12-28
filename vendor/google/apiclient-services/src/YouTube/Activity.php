<?php


namespace Google\Service\YouTube;

class Activity extends \Google\Model
{
  protected $contentDetailsType = ActivityContentDetails::class;
  protected $contentDetailsDataType = '';
  
  public $etag;
  
  public $id;
  
  public $kind;
  protected $snippetType = ActivitySnippet::class;
  protected $snippetDataType = '';

  
  public function setContentDetails(ActivityContentDetails $contentDetails)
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
  
  public function setSnippet(ActivitySnippet $snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
}


class_alias(Activity::class, 'Google_Service_YouTube_Activity');
