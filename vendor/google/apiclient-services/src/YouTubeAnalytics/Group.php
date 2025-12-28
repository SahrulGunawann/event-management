<?php


namespace Google\Service\YouTubeAnalytics;

class Group extends \Google\Model
{
  protected $contentDetailsType = GroupContentDetails::class;
  protected $contentDetailsDataType = '';
  protected $errorsType = Errors::class;
  protected $errorsDataType = '';
  
  public $etag;
  
  public $id;
  
  public $kind;
  protected $snippetType = GroupSnippet::class;
  protected $snippetDataType = '';

  
  public function setContentDetails(GroupContentDetails $contentDetails)
  {
    $this->contentDetails = $contentDetails;
  }
  
  public function getContentDetails()
  {
    return $this->contentDetails;
  }
  
  public function setErrors(Errors $errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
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
  
  public function setSnippet(GroupSnippet $snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
}


class_alias(Group::class, 'Google_Service_YouTubeAnalytics_Group');
