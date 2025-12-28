<?php


namespace Google\Service\DomainsRDAP;

class RdapResponse extends \Google\Collection
{
  protected $collection_key = 'rdapConformance';
  
  public $description;
  
  public $errorCode;
  protected $jsonResponseType = HttpBody::class;
  protected $jsonResponseDataType = '';
  
  public $lang;
  protected $noticesType = Notice::class;
  protected $noticesDataType = 'array';
  
  public $rdapConformance;
  
  public $title;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setErrorCode($errorCode)
  {
    $this->errorCode = $errorCode;
  }
  
  public function getErrorCode()
  {
    return $this->errorCode;
  }
  
  public function setJsonResponse(HttpBody $jsonResponse)
  {
    $this->jsonResponse = $jsonResponse;
  }
  
  public function getJsonResponse()
  {
    return $this->jsonResponse;
  }
  
  public function setLang($lang)
  {
    $this->lang = $lang;
  }
  
  public function getLang()
  {
    return $this->lang;
  }
  
  public function setNotices($notices)
  {
    $this->notices = $notices;
  }
  
  public function getNotices()
  {
    return $this->notices;
  }
  
  public function setRdapConformance($rdapConformance)
  {
    $this->rdapConformance = $rdapConformance;
  }
  
  public function getRdapConformance()
  {
    return $this->rdapConformance;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(RdapResponse::class, 'Google_Service_DomainsRDAP_RdapResponse');
