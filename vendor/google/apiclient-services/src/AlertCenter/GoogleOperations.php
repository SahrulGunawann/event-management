<?php


namespace Google\Service\AlertCenter;

class GoogleOperations extends \Google\Collection
{
  protected $collection_key = 'affectedUserEmails';
  
  public $affectedUserEmails;
  protected $attachmentDataType = Attachment::class;
  protected $attachmentDataDataType = '';
  
  public $description;
  
  public $domain;
  
  public $header;
  
  public $title;

  
  public function setAffectedUserEmails($affectedUserEmails)
  {
    $this->affectedUserEmails = $affectedUserEmails;
  }
  
  public function getAffectedUserEmails()
  {
    return $this->affectedUserEmails;
  }
  
  public function setAttachmentData(Attachment $attachmentData)
  {
    $this->attachmentData = $attachmentData;
  }
  
  public function getAttachmentData()
  {
    return $this->attachmentData;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setHeader($header)
  {
    $this->header = $header;
  }
  
  public function getHeader()
  {
    return $this->header;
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


class_alias(GoogleOperations::class, 'Google_Service_AlertCenter_GoogleOperations');
